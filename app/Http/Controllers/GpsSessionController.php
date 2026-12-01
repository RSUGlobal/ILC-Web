<?php

namespace App\Http\Controllers;

use App\Models\GpsPresence;
use App\Models\GpsSession;
use App\Models\Semester;
use App\Models\Student;
use App\Models\TeamLeader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GpsSessionController extends Controller
{
    public const B7_LAT = 13.9657504;
    public const B7_LNG = 100.5860580;
    public const RADIUS = 28;

    public function create(Request $request)
    {
        $this->ensureStaff();
        $duty = null;
        if ($request->filled('duty')) {
            $duty = GpsSession::where('join_code', $request->query('duty'))->where('kind', 'duty')->first();
        }

        return view('gps.create', [
            'duty' => $duty,
            'kind' => $duty ? 'teach' : $request->query('kind', 'duty'),
            'days' => Semester::DAYS,
            'slots' => Semester::TEAM_LEADER_TIME_SLOTS,
        ]);
    }

    public function store(Request $request)
    {
        $this->ensureStaff();
        $kind = $request->input('kind') === 'duty' ? 'duty' : 'teach';

        $data = $request->validate([
            'kind' => ['required', 'in:duty,teach'],
            'host_name' => ['required', 'string', 'max:80'],
            'host_code' => ['required', 'string', 'max:20'],
            'day' => ['nullable', 'string', Rule::in(Semester::DAYS)],
            'week_no' => ['nullable', 'integer', 'min:1', 'max:20'],
            'slot' => ['nullable', 'string', Rule::in(Semester::TEAM_LEADER_TIME_SLOTS)],
            'course_code' => ['nullable', 'string', 'max:40'],
            'place' => ['required', 'in:b7,here'],
            'center_lat' => ['nullable', 'numeric'],
            'center_lng' => ['nullable', 'numeric'],
            'head_section' => ['nullable', 'boolean'],
            'duty_code' => ['nullable', 'string', 'max:8'],
        ]);

        $slot = $data['slot'] ?? null;
        [$in, $out] = $this->slotTimes($slot);
        if ($kind === 'duty') {
            $request->validate([
                'day' => ['required', 'string', Rule::in(Semester::DAYS)],
                'week_no' => ['required', 'integer'],
                'slot' => ['required', 'string', Rule::in(Semester::TEAM_LEADER_TIME_SLOTS)],
            ]);
            $taken = GpsSession::where('kind', 'duty')
                ->where('status', 'open')
                ->where('day', $data['day'])
                ->where('week_no', $data['week_no'])
                ->where('planned_in', $in)
                ->exists();
            if ($taken) {
                return back()->withInput()->with('error', 'That day and time already has an open team-leader shift.');
            }
        }

        if ($data['place'] === 'b7') {
            $lat = self::B7_LAT;
            $lng = self::B7_LNG;
        } else {
            $lat = $request->input('center_lat');
            $lng = $request->input('center_lng');
            if (! is_numeric($lat) || ! is_numeric($lng)) {
                return back()->withInput()->with('error', 'Location was blocked. Allow location to use Current location, or choose Building B7.');
            }
        }

        $duty = null;
        if ($kind === 'teach' && ! empty($data['duty_code'])) {
            $duty = GpsSession::where('join_code', $data['duty_code'])->where('kind', 'duty')->where('status', 'open')->first();
        }

        $session = GpsSession::create([
            'kind' => $kind,
            'host_user_id' => Auth::id(),
            'duty_session_id' => $duty?->id,
            'join_code' => $this->code(),
            'title' => $kind === 'duty' ? 'Team-leader shift' : $this->greeting($in),
            'course_code' => $kind === 'teach' ? ($data['course_code'] ?: null) : 'DUTY',
            'host_name' => $data['host_name'],
            'host_code' => $data['host_code'],
            'day' => $data['day'] ?? null,
            'week_no' => $data['week_no'] ?? null,
            'planned_in' => $in,
            'planned_out' => $out,
            'center_lat' => $lat,
            'center_lng' => $lng,
            'radius_m' => self::RADIUS,
            'place' => $data['place'],
            'head_section' => $kind === 'duty' && $request->boolean('head_section'),
            'status' => 'open',
            'started_at' => now(),
        ]);

        $role = Auth::user()->role;
        if ($session->head_section && $role === 'team_leader') {
            $role = 'head';
        }

        GpsPresence::create([
            'session_id' => $session->id,
            'user_id' => Auth::id(),
            'display_name' => $data['host_name'],
            'role' => $role,
            'student_code' => $data['host_code'],
            'status' => 'present',
            'duty' => $kind === 'duty' ? 'waiting' : null,
            'checked_in_at' => now(),
            'last_seen_at' => now(),
        ]);

        if ($duty) {
            GpsPresence::where('session_id', $duty->id)->where('user_id', Auth::id())->update([
                'duty' => 'teaching',
                'status' => 'present',
                'last_seen_at' => now(),
            ]);
        }

        return redirect()->route('gps.show', $session->join_code);
    }

    public function openCode(Request $request)
    {
        $code = strtoupper((string) $request->input('code'));
        if (! preg_match('/^[A-Z0-9]{6}$/', $code) || ! GpsSession::where('join_code', $code)->exists()) {
            return back()->withInput()->withErrors(['code' => 'That class code is not valid.']);
        }

        return redirect()->route('gps.show', $code);
    }

    public function show(string $code)
    {
        $session = GpsSession::where('join_code', strtoupper($code))->firstOrFail();
        $this->refresh($session);
        $session->load(['presences' => fn ($q) => $q->orderBy('checked_in_at')]);
        $me = $session->presences->firstWhere('user_id', Auth::id());
        $linked = null;
        if ($session->kind === 'duty') {
            $linked = GpsSession::where('duty_session_id', $session->id)->where('status', 'open')->latest('id')->first();
        }

        return view('gps.show', [
            'session' => $session,
            'me' => $me,
            'linked' => $linked,
            'canManage' => Auth::id() === $session->host_user_id || Auth::user()->role === 'admin',
        ]);
    }

    public function join(Request $request, string $code)
    {
        $session = GpsSession::where('join_code', strtoupper($code))->where('status', 'open')->firstOrFail();
        $user = Auth::user();

        if ($user->role === 'student' && $session->kind === 'duty') {
            return back()->with('error', 'Students cannot join a team-leader shift. Scan the class QR after Teach now.');
        }

        $origin = null;
        if ($user->role === 'student') {
            $request->validate(['origin' => ['required', 'in:thai,non-thai']]);
            $origin = $request->input('origin');
        }

        $profile = $this->profile($user);
        GpsPresence::updateOrCreate(
            ['session_id' => $session->id, 'user_id' => $user->id],
            [
                'display_name' => $profile['name'],
                'role' => $user->role,
                'student_code' => $profile['code'],
                'origin' => $origin,
                'status' => 'present',
                'duty' => $session->kind === 'duty' ? 'waiting' : null,
                'checked_in_at' => now(),
                'last_seen_at' => now(),
                'weak_since' => null,
            ]
        );

        return redirect()->route('gps.show', $session->join_code);
    }

    public function ping(Request $request, string $code)
    {
        $session = GpsSession::where('join_code', strtoupper($code))->firstOrFail();
        $row = GpsPresence::where('session_id', $session->id)->where('user_id', Auth::id())->first();
        if (! $row || $session->status !== 'open') {
            return response()->json(['ok' => false, 'status' => $row->status ?? 'absent', 'open' => $session->status === 'open']);
        }

        if (in_array($row->duty, ['teaching', 'called'], true) && $session->kind === 'duty') {
            $row->update(['last_seen_at' => now(), 'status' => 'present']);
            return response()->json(['ok' => true, 'status' => 'teaching', 'open' => true]);
        }

        if ($request->boolean('denied')) {
            $weakSince = $row->weak_since ?? now();
            $status = now()->diffInSeconds($weakSince) >= 60 ? 'absent' : 'weak';
            $row->update(['status' => $status, 'weak_since' => $weakSince, 'last_seen_at' => now()]);

            return response()->json(['ok' => true, 'status' => $status, 'open' => true, 'denied' => true]);
        }

        $lat = $request->input('lat');
        $lng = $request->input('lng');
        $accuracy = (float) $request->input('accuracy', 0);
        if (! is_numeric($lat) || ! is_numeric($lng) || $accuracy > 100) {
            $row->update(['last_seen_at' => now()]);
            return response()->json(['ok' => true, 'status' => $row->status, 'open' => true, 'ignored' => true]);
        }

        $distance = $this->meters((float) $lat, (float) $lng, (float) $session->center_lat, (float) $session->center_lng);
        $inside = $distance <= $session->radius_m;
        $status = 'present';
        $weakSince = null;
        if (! $inside) {
            $weakSince = $row->weak_since ?? now();
            $status = now()->diffInSeconds($weakSince) >= 60 ? 'absent' : 'weak';
        }
        $row->update([
            'lat' => $lat,
            'lng' => $lng,
            'distance_m' => (int) round($distance),
            'status' => $status,
            'weak_since' => $inside ? null : $weakSince,
            'last_seen_at' => now(),
        ]);

        return response()->json([
            'ok' => true,
            'status' => $status,
            'distance' => (int) round($distance),
            'open' => true,
        ]);
    }

    public function end(string $code)
    {
        $session = GpsSession::where('join_code', strtoupper($code))->firstOrFail();
        if (Auth::id() !== $session->host_user_id && Auth::user()->role !== 'admin') {
            abort(403);
        }
        $session->update(['status' => 'ended', 'ended_at' => now()]);

        if ($session->duty_session_id) {
            $duty = GpsSession::find($session->duty_session_id);
            if ($duty && $duty->status === 'open') {
                GpsPresence::where('session_id', $duty->id)->where('user_id', $session->host_user_id)->update([
                    'duty' => 'waiting',
                    'status' => 'present',
                    'last_seen_at' => now(),
                    'weak_since' => null,
                ]);
                return redirect()->route('gps.show', $duty->join_code)->with('success', 'Class ended. You are back on the shift.');
            }
        }

        return redirect()->route('gps.show', $session->join_code)->with('success', 'Session ended.');
    }

    public function admin()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }
        $sessions = GpsSession::withCount('presences')->latest('id')->limit(80)->get();

        return view('gps.admin', ['sessions' => $sessions]);
    }

    public function export(string $code)
    {
        if (Auth::user()->role !== 'admin' && Auth::user()->role !== 'team_leader' && Auth::user()->role !== 'mentor') {
            abort(403);
        }
        $session = GpsSession::where('join_code', strtoupper($code))->firstOrFail();
        $this->refresh($session);
        $rows = GpsPresence::where('session_id', $session->id)->orderBy('role')->orderBy('display_name')->get();

        $lines = ["name,id,role,origin,status,check_in,last_seen,session,day,week,time"];
        foreach ($rows as $row) {
            $lines[] = implode(',', [
                $this->csv($row->display_name),
                $this->csv($row->student_code),
                $this->csv($row->role === 'head' ? 'Head team-leader' : $row->role),
                $this->csv($row->origin),
                $this->csv($row->status),
                $this->csv(optional($row->checked_in_at)->format('Y-m-d H:i')),
                $this->csv(optional($row->last_seen_at)->format('Y-m-d H:i')),
                $this->csv($session->title),
                $this->csv($session->day),
                $this->csv($session->week_no),
                $this->csv(trim(($session->planned_in ?? '').'-'.($session->planned_out ?? ''), '-')),
            ]);
        }

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="gps-'.$session->join_code.'.csv"',
        ]);
    }

    private function ensureStaff(): void
    {
        if (! in_array(Auth::user()->role, ['team_leader', 'mentor', 'admin'], true)) {
            abort(403);
        }
    }

    private function profile($user): array
    {
        if ($user->role === 'student') {
            $student = Student::where('user_id', $user->id)->first();
            return ['name' => $user->name, 'code' => $student->student_id ?? ''];
        }
        if ($user->role === 'team_leader') {
            $leader = TeamLeader::where('user_id', $user->id)->first();
            return ['name' => $user->name, 'code' => $leader->team_leader_id ?? ''];
        }
        return ['name' => $user->name, 'code' => ''];
    }

    private function refresh(GpsSession $session): void
    {
        if ($session->status !== 'open') {
            return;
        }
        foreach ($session->presences as $row) {
            if (in_array($row->duty, ['teaching', 'called'], true)) {
                continue;
            }
            if (! $row->last_seen_at) {
                continue;
            }
            $silent = now()->diffInSeconds($row->last_seen_at);
            $inside = $row->distance_m !== null && $row->distance_m <= $session->radius_m;
            if ($silent < 90) {
                continue;
            }
            $weakSince = $row->weak_since ?? $row->last_seen_at->copy()->addSeconds(90);
            $limit = $inside ? 180 : 60;
            $status = now()->diffInSeconds($weakSince) >= $limit ? 'absent' : 'weak';
            $row->update(['status' => $status, 'weak_since' => $weakSince]);
        }
    }

    private function slotTimes(?string $slot): array
    {
        if (! $slot || ! in_array($slot, Semester::TEAM_LEADER_TIME_SLOTS, true)) {
            return [null, null];
        }

        return explode('-', $slot, 2);
    }

    private function greeting(?string $plannedIn): string
    {
        $hour = (int) substr((string) $plannedIn, 0, 2);
        if ($hour < 11) {
            return 'Good morning';
        }
        if ($hour < 15) {
            return 'Good afternoon';
        }
        return 'Good evening';
    }

    private function code(): string
    {
        do {
            $code = strtoupper(Str::random(6));
        } while (GpsSession::where('join_code', $code)->exists());

        return $code;
    }

    private function meters(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earth = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 2 * $earth * asin(min(1, sqrt($a)));
    }

    private function csv($value): string
    {
        $text = str_replace('"', '""', (string) $value);
        return '"'.$text.'"';
    }
}
