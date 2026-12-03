<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use App\Models\Transaction;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    public function __invoke(string $type, int $id)
    {
        $model = match ($type) {
            'transaction' => Transaction::find($id),
            'debt' => Debt::find($id),
            default => abort(404),
        };
        owned($model);
        abort_unless($model->attachment_path && Storage::disk('local')->exists($model->attachment_path), 404);

        return Storage::disk('local')->response($model->attachment_path, $model->attachment_name, [], request()->boolean('download') ? 'attachment' : 'inline');
    }
}
