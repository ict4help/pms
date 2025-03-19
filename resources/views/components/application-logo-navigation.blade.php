<?php
use App\Models\General as General;
?>
<?php
	if(Schema::hasTable('generals')){
		$imgheight = General::orderBy('id', 'asc')->value('imgheight');
		$imgwidth = General::orderBy('id', 'asc')->value('imgwidth');
	}else{}
?>
@if(Schema::hasTable('generals'))
<img height="{{$imgheight}}" width="{{$imgwidth}}" src="{{route('uploadIconLogin', 'logo.png')}}" alt="PMS">
@endif