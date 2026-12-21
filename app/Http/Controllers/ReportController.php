<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReportRequest;
use App\Models\Section;
use App\Models\Student;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    public function __invoke(ReportRequest $request): Response
    {
        $grade = $request->integer('grade', 1);
        $sectionId = $request->integer('section_id') ?: null;
        $products = config('recordrack.products');
        $product = $request->validated('product', 'pe_shirt');
        $genders = config('recordrack.genders');
        $groups = Student::join('sections', 'sections.id', '=', 'students.section_id')->where('sections.grade', $grade)->when($sectionId, fn ($q) => $q->where('students.section_id', $sectionId))
            ->select($product.' as size', 'gender')->selectRaw('count(*) as quantity')->groupBy($product, 'gender')->get();
        $rows = [];
        foreach (array_unique([...$products[$product]['sizes'], ...$groups->pluck('size')]) as $size) {
            $counts = array_replace(array_fill_keys($genders, 0), $groups->where('size', $size)->pluck('quantity', 'gender')->all());
            $rows[] = ['size' => (string) $size, 'counts' => $counts, 'total' => array_sum($counts)];
        }

        return Inertia::render('rack/report', ['filters' => ['grade' => $grade, 'section_id' => $sectionId, 'product' => $product], 'sections' => Section::orderBy('grade')->orderBy('name')->get(['id', 'grade', 'name']), 'products' => array_map(fn ($item) => $item['label'], $products), 'genders' => $genders, 'rows' => $rows, 'total' => $groups->sum('quantity')]);
    }
}
