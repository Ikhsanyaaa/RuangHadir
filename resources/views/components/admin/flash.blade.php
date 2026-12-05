@if(session('status'))
    <div class="alert alert-success no-print" role="status">
        <span class="material-symbols-outlined" style="font-size: 18px;">check_circle</span>
        <span>{{ session('status') }}</span>
    </div>
@endif
@if($errors->any())
    <div class="alert alert-error no-print" role="alert">
        <span class="material-symbols-outlined" style="font-size: 18px;">error</span>
        <span>{{ $errors->first() }}</span>
    </div>
@endif