<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application;
use App\Http\Requests\StoreApplicationRequest;
use App\Http\Resources\ApplicationResource;
use App\Services\ScoringService;


class ApplicationController extends Controller
{
  
    public function store(Request $request)
    {
        
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:applications',
            'role' => 'required|in:dev,designer',
            'motivation_message' => 'required|min:20',
            'portfolio' => 'nullable|url',
            'cv' => 'required|file|mimes:pdf,doc,docx|max:2048'
        ]);
        
        
        $cvPath = $request->file('cv')->store('cvs', 'public');
        
        $score = (new ScoringService())->calculateScore($validated);
        
        $app = Application::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'motivation_message' => $request->motivation_message,
            'portfolio' => $request->portfolio,
            'cv_path' => $cvPath,
            'score' => $score
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Candidature envoyée !',
            'data' => $app
        ], 201);
    }
    
    
    public function index()
    {
        $applications = Application::orderBy('created_at', 'desc')->get();
        
        return response()->json([
            'success' => true,
            'data' => $applications
        ]);
    }
}
