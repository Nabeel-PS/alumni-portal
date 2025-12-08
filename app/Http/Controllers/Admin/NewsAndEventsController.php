<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Bitfumes\Multiauth\Http\Controllers\AdminController;
use App\Http\Requests\MassDestroyProductRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\NewsAndEvents;

class NewsAndEventsController extends Controller
{
    public function index()
    {
        //abort_unless(\Gate::allows('product_access'), 403);

        $news_and_events = NewsAndEvents::orderBy('id','desc')->get();
        return view('admin.news_and_events.index', compact('news_and_events'));
    }

    public function create()
    {
        //abort_unless(\Gate::allows('product_create'), 403);

        return view('admin.news_and_events.create');
    }

    public function store(Request $request)
    {
        //dd($request->all());
        $data = $request->all();
        if($request->has('image')) {
            $fileName = time() . '_events_default_.' . $request->image->extension();
            $request->image->move(public_path('events'), $fileName);
            $data['image'] = $fileName;
        }
        if($request->has('image2')) {
            $fileName = time() . '_events_image_2.' . $request->image2->extension();
            $request->image3->move(public_path('events'), $fileName);
            $data['image2'] = $fileName;
        }
        if($request->has('image3')) {
            $fileName = time() . '_events_image_3.' . $request->image3->extension();
            $request->image3->move(public_path('events'), $fileName);
            $data['image3'] = $fileName;
        };
        $data['slug'] = $this->clean($request->name);
        //dd($data);
        NewsAndEvents::create($data);
        /*abort_unless(\Gate::allows('product_create'), 403);

        $product = Product::create($request->all());*/

        return redirect()->route('admin.events')->with(['success' => 'Event created successfully!']);
    }

    public function edit($id)
    {
        $newsAndEvents = NewsAndEvents::find($id);
        //abort_unless(\Gate::allows('product_edit'), 403);
        return view('admin.news_and_events.edit', compact('newsAndEvents'));
    }

    public function update(Request $request, $id)
    {
        //abort_unless(\Gate::allows('product_edit'), 403);

        $data = $request->all();
        //dd($data);
        if($request->has('image')) {
            $fileName = time() . '_events_default_.' . $request->image->extension();
            $request->image->move(public_path('events'), $fileName);
            $data['image'] = $fileName;
        }
        if($request->has('image2')) {
            $fileName = time() . '_events_image_2.' . $request->image2->extension();
            $request->image2->move(public_path('events'), $fileName);
            $data['image2'] = $fileName;
        }
        if($request->has('image3')) {
            $fileName = time() . '_events_image_3.' . $request->image3->extension();
            $request->image3->move(public_path('events'), $fileName);
            $data['image3'] = $fileName;
        }
        $data['slug'] = $this->clean($request->name);
        $newsAndEvents = NewsAndEvents::find($id);
        $newsAndEvents->update($data);

        return redirect()->route('admin.events');
    }

    public function show($id)
    {
        $newsAndEvents = NewsAndEvents::find($id);
//        abort_unless(\Gate::allows('product_show'), 403);

        return view('admin.news_and_events.show', compact('newsAndEvents'));
    }

    public function destroy($id)
    {
        $newsAndEvents = NewsAndEvents::find($id);
//        abort_unless(\Gate::allows('product_show'), 403);

        $newsAndEvents->delete();

        return redirect()->route('admin.events')->with(['success' => 'Event deleted successfully!']);
    }

    /*public function massDestroy(MassDestroyProductRequest $request)
    {
        Product::whereIn('id', request('ids'))->delete();

        return response(null, 204);
    }*/

    function clean($string) {
        $string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.

        return preg_replace('/[^A-Za-z0-9\-]/', '-', $string); // Removes special chars.
    }
}
