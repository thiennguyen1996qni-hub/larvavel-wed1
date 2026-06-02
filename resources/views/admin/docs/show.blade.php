@include('admin._partials.header')

<div class="container mt-4">
    <h1>{{ $title }}</h1>
    <div style="white-space: pre-wrap; background:#f8f9fa; padding:1rem; border:1px solid #e1e1e1;">
        {!! nl2br(e($content)) !!}
    </div>
</div>

@include('admin._partials.footer')
