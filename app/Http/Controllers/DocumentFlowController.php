<?php

namespace App\Http\Controllers;

use App\Services\DocumentFlowService;
use Illuminate\Http\Request;

class DocumentFlowController extends Controller
{
    public function __construct(private DocumentFlowService $flow) {}

    /** Cari dokumen berdasarkan nomor, lalu tampilkan document flow-nya. */
    public function index(Request $request)
    {
        $number = trim((string) $request->query('number'));
        if ($number !== '') {
            foreach (DocumentFlowService::TYPES as $type => [$class]) {
                $model = $type === 'PAY' ? null : $class::where('number', $number)->first();
                if ($model) {
                    return redirect()->route('docflow.show', [$type, $model->id]);
                }
            }

            return back()->with('error', "Dokumen {$number} tidak ditemukan.");
        }

        return view('docflow.index');
    }

    public function show(string $type, int $id)
    {
        abort_unless(isset(DocumentFlowService::TYPES[$type]) && DocumentFlowService::find($type, $id), 404);
        $tree = $this->flow->tree($type, $id);

        return view('docflow.show', compact('tree', 'type', 'id'));
    }
}
