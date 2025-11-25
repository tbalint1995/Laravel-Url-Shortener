@extends('layouts.main')

@section('title', __('Lista'))
    
@section('headline', __('URL List'))
    
@section('content')
 
<table class="table table-striped">
    <thead>
        <tr>
            <th>{{__('id')}}</th>
            <th>{{__('Original URL')}}</th>
            <th>{{__('Code')}}</th>
            <th>{{__('Redirect URL')}}</th>
            <th>{{__('Test')}}</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($list as $item)
        <tr>
            <td>{{$item->id}}</td>
            <td class="w-50">
                <a class="text-truncate" href="{{$item->original_url}}" target="_blank" rel="noopener noreferrer">{{$item->original_url}}</a>
            </td>
            <td>{{$item->redirect_code}}</td>
            <td  class="w-25"><a class="text-truncate" href="{{ route('go', [
                'redirect' => $item->redirect_code
            ]) }}" target="_blank">{{ route('go', [
                'redirect' => $item->redirect_code
            ]) }}</a></td>
            <td>
                <a href="{{ route('go', [
                    'redirect' => $item->redirect_code
                ]) }}" target="_blank"  class="btn btn-success btn-sm">{{__('Visit')}}</a>
            </td>
        </tr>
        @endforeach
    </tbody>
 
</div>
@endsection