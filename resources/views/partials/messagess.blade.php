@if(count($errors) > 0)
    @foreach($errors->all() as $error)
        <div class="alert alert-danger text-center">
            {!! $error !!}
        </div>
    @endforeach
@endif

@if(session('success'))
    <div class="alert alert-success text-center">
        {!! session('success') !!}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger text-center">
        {!! session('error') !!}
    </div>
@endif

@if (session('erroroops'))
    <script src="{{ url('public/quickadmin/js') }}/sweetalert2_11.js"></script>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: "{!! session('erroroops') !!}"
        });
    </script>
@endif

@if(session('errorhigh'))
    <div class="container alert alert-danger text-center"><br><br><br>
        {!! session('errorhigh') !!}
    </div>
@endif