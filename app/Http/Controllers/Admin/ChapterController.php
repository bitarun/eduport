<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChapterRequest;
use App\Models\Chapter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChapterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ChapterRequest $request)
    {
        $chapter = Chapter::create($request->validated());
        return response_toast_success('سرفصل موردنظر با موفقیت ایجاد شد.', ['chapter' => $chapter]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Chapter $chapter)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Chapter $chapter)
    {
        return response()->json($chapter);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ChapterRequest $request, Chapter $chapter)
    {
        $chapter->update($request->validated());
        return response_toast_success('سرفصل موردنظر با موفقیت ویرایش شد.', ['chapter' => $chapter]);
    }

    public function updateOrder(Request $request)
    {
        $request->validate([
            'chapters' => 'required|array|min:1',
            'chapters.*.id' => ['required', 'integer', 'distinct', 'exists:chapters,id'],
            'chapters.*.order' => ['required', 'integer', 'min:1', 'distinct'],
        ]);

        DB::transaction(function () use ($request) {

            $this->updateOrderQuery($request->chapters);

            $this->updateOrderQuery($request->chapters, false);
        });

        return response_toast_success('جابه‌جایی ها با موفقیت اعمال شدند.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chapter $chapter)
    {
        //
    }

    private function updateOrderQuery($chapters, $temporary = true)
    {
        foreach ($chapters as $chapter) {
            $orderValue = $temporary ? -1 * $chapter['order'] : $chapter['order'];
            Chapter::where('id', $chapter['id'])->update(['order' => $orderValue]);
        }
    }
}
