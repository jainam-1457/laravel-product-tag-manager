<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Rule;
use Illuminate\Http\Request;

class RuleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rules = Rule::latest()->paginate(10);
        return view('rules.index', compact('rules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('rules.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'conditions' => 'required|array|min:1',
            'apply_tags' => 'required|string',
        ]);

        Rule::create([
            'name'       => $request->name,
            'conditions' => $request->conditions,
            'apply_tags' => $request->apply_tags,
        ]);

        if ($request->ajax()) {
            return response()->json(['message' => 'Rule created successfully!']);
        }

        return redirect()->route('rules.index')->with('success', 'Rule created successfully.');
    }

    public function applyRule(Rule $rule)
    {
        $products = Product::all();
        $applied = 0;

        foreach ($products as $product) {
            $match = true;

            foreach ($rule->conditions as $cond) {
                $field = $cond['field'];
                $operator = $cond['operator'];
                $value = $cond['value'];

                if (!isset($product->$field)) {
                    $match = false;
                    break;
                }

                switch ($operator) {
                    case '==': $match = $product->$field == $value; break;
                    case '>':  $match = $product->$field > $value; break;
                    case '<':  $match = $product->$field < $value; break;
                    default: $match = false;
                }

                if (!$match) break;
            }

            if ($match) {
                $tags = $product->tags ?? [];
                $newTags = array_merge($tags, explode(',', $rule->apply_tags));
                $product->update(['tags' => array_unique($newTags)]);
                $applied++;
            }
        }

        return response()->json(['message' => "Rule applied to {$applied} products."]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Rule $rule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rule $rule)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rule $rule)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rule $rule)
    {
        //
    }
}
