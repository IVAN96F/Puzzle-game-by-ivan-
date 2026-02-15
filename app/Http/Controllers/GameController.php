<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Score;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    private $scoreFile;
    private $userFile;

    // CAMPAIGN CONFIGURATION
    // Levels progress in difficulty (Grid Size) and strictness (Time/Moves).
    private $campaignLevels = [
        1 => ['grid' => 3, 'par_time' => 120, 'par_moves' => 50, 'name' => 'Beginner Steps'],
        2 => ['grid' => 3, 'par_time' => 60, 'par_moves' => 40, 'name' => 'Speed Run 3x3'],
        3 => ['grid' => 4, 'par_time' => 180, 'par_moves' => 100, 'name' => 'Challenge 4x4'],
        4 => ['grid' => 4, 'par_time' => 120, 'par_moves' => 80, 'name' => 'Master 4x4'],
        5 => ['grid' => 5, 'par_time' => 300, 'par_moves' => 200, 'name' => 'The Ultimate 5x5'],
    ];

    public function __construct()
    {
        $this->scoreFile = storage_path('app/scores.json');
        $this->userFile = storage_path('app/users.json');

        if (!file_exists($this->scoreFile))
            file_put_contents($this->scoreFile, json_encode([]));
        if (!file_exists($this->userFile))
            file_put_contents($this->userFile, json_encode([]));
    }

    // --- HELPERS ---
    private function getScores()
    {
        return json_decode(file_get_contents($this->scoreFile), true) ?? [];
    }
    private function saveScores($data)
    {
        file_put_contents($this->scoreFile, json_encode($data, JSON_PRETTY_PRINT));
    }

    private function getUsers()
    {
        return json_decode(file_get_contents($this->userFile), true) ?? [];
    }
    private function saveUsers($data)
    {
        file_put_contents($this->userFile, json_encode($data, JSON_PRETTY_PRINT));
    }

    public function index()
    {
        return view('welcome');
    }

    // --- API: CORE GAME ---
    public function saveScore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'level' => 'required|integer',
            'time' => 'required|integer',
            'moves' => 'required|integer'
        ]);

        // Save Global Score
        $scores = $this->getScores();
        $scores[] = array_merge($validated, ['timestamp' => time()]);
        $this->saveScores($scores);

        return response()->json(['success' => true]);
    }

    public function getLeaderboard($level)
    {
        $scores = $this->getScores();
        $sort = request()->query('sort', 'time');

        $filtered = array_filter($scores, function ($s) use ($level) {
            return $s['level'] == $level;
        });

        usort($filtered, function ($a, $b) use ($sort) {
            if ($sort === 'moves') {
                if (($a['moves'] ?? 9999) == ($b['moves'] ?? 9999))
                    return $a['time'] - $b['time'];
                return ($a['moves'] ?? 9999) - ($b['moves'] ?? 9999);
            }
            return $a['time'] - $b['time'];
        });

        return response()->json(array_slice($filtered, 0, 10));
    }

    public function getImages()
    {
        $files = glob(public_path('uploads/*.{jpg,jpeg,png,webp,avif}'), GLOB_BRACE);
        $defaults = glob(public_path('*.{jpg,jpeg,png,webp,avif}'), GLOB_BRACE);
        $all = array_merge($defaults, $files);

        $urls = array_map(function ($f) {
            return strpos($f, 'uploads') !== false ? asset('uploads/' . basename($f)) : asset(basename($f));
        }, $all);

        return response()->json(array_values($urls));
    }

    // --- API: CAMPAIGN & PROFILES ---

    public function getProfile($username)
    {
        $users = $this->getUsers();

        // Return existing or default structure
        $data = $users[$username] ?? [
            'stars' => 0,
            'max_level' => 1,
            'levels' => [] // [level_id => ['stars'=>x, 'best_time'=>y]]
        ];

        return response()->json([
            'profile' => $data,
            'campaign_config' => $this->campaignLevels
        ]);
    }

    public function updateProgress(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'level_id' => 'required|integer',
            'time' => 'required|integer',
            'moves' => 'required|integer'
        ]);

        $users = $this->getUsers();
        $u = $request->name;
        $lid = $request->level_id;

        // Init user if empty (edge case)
        if (!isset($users[$u])) {
            $users[$u] = ['stars' => 0, 'max_level' => 1, 'levels' => []];
        }

        // Calculate Stars
        $cfg = $this->campaignLevels[$lid] ?? null;
        $stars = 1; // Default for clear
        if ($cfg) {
            if ($request->time <= $cfg['par_time'] && $request->moves <= $cfg['par_moves']) {
                $stars = 3;
            } elseif ($request->time <= $cfg['par_time'] || $request->moves <= $cfg['par_moves']) {
                $stars = 2;
            }
        }

        // Update User Data
        if (!isset($users[$u]['levels'][$lid])) {
            $users[$u]['levels'][$lid] = ['stars' => 0];
        }

        // Only add NEW stars
        $currentStars = $users[$u]['levels'][$lid]['stars'];
        if ($stars > $currentStars) {
            $users[$u]['stars'] += ($stars - $currentStars);
            $users[$u]['levels'][$lid]['stars'] = $stars;
        }

        // Unlock next level
        if ($lid == $users[$u]['max_level'] && $lid < count($this->campaignLevels)) {
            $users[$u]['max_level']++;
        }

        $this->saveUsers($users);

        return response()->json([
            'success' => true,
            'stars_earned' => $stars,
            'new_total_stars' => $users[$u]['stars'],
            'next_level' => $users[$u]['max_level']
        ]);
    }

    // --- ADMIN ---
    public function admin()
    {
        $scores = $this->getScores();
        $totalGames = count($scores);
        $totalUsers = count($this->getUsers());
        $images = $this->getImages()->getData();

        // Transform scores for table
        $usersMap = [];
        foreach ($scores as $s) {
            $n = $s['name'];
            if (!isset($usersMap[$n]))
                $usersMap[$n] = ['name' => $n, 'games' => 0, 'best_time' => 9999];
            $usersMap[$n]['games']++;
        }
        $users = array_map(function ($u) {
            return (object) $u; }, array_values($usersMap));

        return view('admin', compact('totalGames', 'totalUsers', 'images', 'users'));
    }

    public function uploadImage(Request $request)
    {
        $request->validate(['image' => 'required|image|max:2048']);
        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads'), $imageName);
        return back()->with('success', 'Image uploaded!');
    }

    public function deleteImage(Request $request)
    {
        $path = public_path('uploads/' . basename($request->url));
        if (file_exists($path)) {
            unlink($path);
            return back()->with('success', 'Deleted');
        }
        return back();
    }

    public function deleteUser($name)
    {
        $scores = array_filter($this->getScores(), function ($s) use ($name) {
            return $s['name'] !== $name; });
        $this->saveScores(array_values($scores));

        $users = $this->getUsers();
        unset($users[$name]);
        $this->saveUsers($users);

        return back()->with('success', 'User deleted');
    }
}
