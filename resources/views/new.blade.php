@extends('layouts.main')

@section('title', __('New redirect'))
    
@section('headline', __('New  redirect'))
    
@section('content')
<form action="{{ route('post.new') }}" method="post" novalidate class="input-group">
    @csrf
    <input placeholder="{{__('Enter a valid FQDN format (absolute) URL, starting with http:// or https://')}}" type="url" name="original_url" class="form-control" value="{{old('original_url')}}"> <span class="input-group-text">
        <button class="btn btn-success btn-sm">{{__('Save')}}</button>
    </span>
</form>
@error('original_url')
    <span class="text-danger">{{$message}}</span>
@enderror
@endsection