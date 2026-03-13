<?php
namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::latest()->get();
        return view('portfolio.index', compact('portfolios'));
    }

    public function create()
    {
        return view('portfolio.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'project_name' => 'required|string',
            'description' => 'nullable|string',
            'project_image' => 'nullable|image',
            'stack' => 'nullable|string',
            'is_active' => 'nullable',
        ]);

        $data['user_id'] = Auth::id();

        if ($request->hasFile('project_image')) {
            $data['project_image'] = $request->file('project_image')->store('portfolio','public');
        }

        Portfolio::create($data);

        return redirect()->route('portfolio.index')->with('success','Portfolio Added');
    }

    public function edit(Portfolio $portfolio)
    {
        return view('portfolio.edit', compact('portfolio'));
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $data = $request->validate([
            'project_name' => 'required|string',
            'description' => 'nullable|string',
            'project_image' => 'nullable|image',
            'stack' => 'nullable|string',
            'is_active' => 'nullable',
        ]);

        if ($request->hasFile('project_image')) {
            $data['project_image'] = $request->file('project_image')->store('portfolio','public');
        }

        $portfolio->update($data);

        return redirect()->route('portfolio.index')->with('success','Portfolio Updated');
    }

    public function destroy(Portfolio $portfolio)
    {
        $portfolio->delete();
        return redirect()->route('portfolio.index')->with('success','Portfolio Deleted');
    }


public function frontendIndex()
{
    // Get only active portfolios for frontend
    $portfolios = Portfolio::where('is_active', 1)->latest()->get();
    return view('portfolio.frontend.index', compact('portfolios'));
}

public function show(Portfolio $portfolio)
{
    // Show single portfolio project
    return view('portfolio.frontend.show', compact('portfolio'));
}









    
}