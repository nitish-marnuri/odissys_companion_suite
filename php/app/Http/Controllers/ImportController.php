<?php

namespace App\Http\Controllers;

use App\Models\Import;
use App\Support\Data\ScwsImporter;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rules\File;

class ImportController extends Controller
{
    public function createScwsImport()
    {
        $this->authorize('import-questionnaires');

        return view('import.create');
    }

    public function showScwsImport(Import $import)
    {
        $this->authorize('import-questionnaires');

        return view('import.show', compact('import'));
    }

    public function storeScwsImport(Request $request, ScwsImporter $importer)
    {
        $this->authorize('import-questionnaires');

        $validated = $request->validate([
            'file' => ['required', File::types('text/csv')->max(size: 2048)->min(2)],
        ]);

        /** @var UploadedFile $file */
        $file = $validated['file'];

        $file->storeAs('', 'latest_scws_import.csv');

        $import = 1;

        if (app()->environment() === 'local') {
            $import = $importer->import($file->path());
        }

        return redirect()->route('scws-questionnaires.import.show', $import)
            ->with('questionnaires.scws.imported', true);
    }
}
