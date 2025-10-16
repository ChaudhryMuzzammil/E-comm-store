@extends('admin.admin_master')
@section('admin') 

<div class="page-wrapper">
			<div class="page-content">
			 
				 

<div class="card radius-10">
						<div class="card-body">
							<div class="d-flex align-items-center">
	<div>
		<h5 class="mb-0">Pending Users Requests </h5>
	</div>
	<div class=" ms-auto"><b>Total Users : <span class="badge badge-pill" style="background: #FF0000;">{{ count($Users)}}</span></b>
    </div>
</div>
<hr>
<div class="table-responsive">
	<table class="table align-middle mb-0">
		<thead class="table-light">
			<tr>
				<th>Sr. No.</th>
				<th>Name</th>
				<th>Email</th>				 
				<th>Action</th>
			</tr>
		</thead>
		<tbody>
		@php($i = 1)
		@foreach($Users as $item)
		
			
			<tr>
				<td>{{ $i++ }}</td>
				<td>{{$item->name}}</td>
				<td>{{$item->email}}</td>		 
				<td>	
	<a href="{{ route('user.details',$item->id) }}" class="btn btn-primary">Details</a>				
					 
				</td>
			</tr>
		
			 @endforeach
		</tbody>
	</table>
</div>
						</div>
					</div>




			</div>
		</div>


@endsection

