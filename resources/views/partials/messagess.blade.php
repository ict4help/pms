@if(count($errors) > 0)
	@foreach($errors->all() as $error)
		<div class="alert alert-danger text-center">
			{{$error}}
		</div>
	@endforeach
@endif

@if(session('success'))
	<div class="alert alert-success text-center">
		{{session('success')}}
	</div>
	
@endif

@if(session('error'))
	<div class="alert alert-danger text-center">
		{{session('error')}}
	</div>
	
@endif

@if (session('erroroops'))
    <!-- https://cdn.jsdelivr.net/npm/sweetalert2@11 -->
	<script src="{{ url('public/quickadmin/js') }}/sweetalert2_11.js"></script> <!-- For error message popup -->
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: "{{ session('erroroops') }}"
        });
    </script>
@endif

@if(session('errorhigh'))
	<div class="container alert alert-danger text-center"><br><br><br>
		{{session('errorhigh')}}
	</div>
	
@endif

@if(count($errors))
	<div class="alert alert-danger text-center">
			{{session('error')}}
	</div>
	
@endif