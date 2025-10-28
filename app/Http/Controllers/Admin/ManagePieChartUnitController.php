<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ManagePercentageUnit;
use Illuminate\Http\Request;

class ManagePieChartUnitController extends Controller
{
    public function edit()
    {
        $units = ManagePercentageUnit::first();
        return view('admin.global.pie-chart.edit',compact('units'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'quality_percentage_unit' => 'required|integer|min:0|max:100',
            'sustainable_percentage_unit' => 'required|integer|min:0|max:100',
            'design_percentage_unit' => 'required|integer|min:0|max:100',
        ]);

        $unit = ManagePercentageUnit::first();

        if ($unit) {
            $unit->update([
                'quality_percentage_unit' => $request->quality_percentage_unit,
                'sustainable_percentage_unit' => $request->sustainable_percentage_unit,
                'design_percentage_unit' => $request->design_percentage_unit,
            ]);
        } else {
            ManagePercentageUnit::create([
                'quality_percentage_unit' => $request->quality_percentage_unit,
                'sustainable_percentage_unit' => $request->sustainable_percentage_unit,
                'design_percentage_unit' => $request->design_percentage_unit,
            ]);
        }

        return redirect()->back()->with('success', 'Pie chart units updated successfully!');
    }

}
