@extends('admin.admin_master')
@section('admin')
 

<div class="page-wrapper">
			<div class="page-content">
                <div class="card radius-10">
						<div class="card-body">
							<div class="d-flex align-items-center">
                                <div>
                                    <h5 class="mb-0">All Users </h5>
                                </div>
                                <div class=" ms-auto"><b>Total Users : <span class="badge badge-pill" style="background: #FF0000;">{{ count($users)}}</span></b>
                                </div>
                            </div>
                                <hr>
<div class="table-responsive">
	<table class="table align-middle mb-0">
		<thead class="table-light">
			<tr>
				<th>Sr. No.</th>
				<th>User Name </th>	
				<th>User Email </th>
                <th>Created At </th>	
				<th>Varified At </th>
				<th>Action</th>
			</tr>
		</thead>
		<tbody>
			@php($i = 1)
			@foreach($users as $item)
			<tr>
		    <td>{{ $i++ }}</td>
		    <td>{{ $item->name }}</td>	
		    <td>{{ $item->email }}</td>
            <td>{{ $item->created_at->diffForHumans()}}</td>	
		    <td>{{ $item->email_verified_at}}</td>	 
				 
				<td>
	<a href="{{ route('user.delete',$item->id) }}" class="btn btn-danger" id="delete" >Delete </a>				
					 
				</td>
			</tr>
			@endforeach
			 
		</tbody>
	</table>
                        </div>
						</div>
					</div>




				{{ $users->links('vendor.pagination.custom') }}	


			</div>
		</div>
 
@endsection