<div class="sidebar-wrapper" data-simplebar="true">
			<div class="sidebar-header">
				<div>
					<img src="{{ asset('backend/assets/images/logo-icon.png') }}" class="logo-icon" alt="logo icon">
				</div>
				<div>
					<h4 class="logo-text">Crockery Admin Panel</h4>
				</div>
				<div class="toggle-icon ms-auto"><i class='bx bx-arrow-to-left'></i>
				</div>
			</div>
			<!--navigation-->
			<ul class="metismenu" id="menu">
						<li>
							<a href="javascript:;"  class="has-arrow">
								<div class="parent-icon"><i class='bx bx-user'></i>
								</div>
								<div class="menu-title">User Management</div>
							</a>
							<ul>
								<li> <a href="{{ url('/dashboard') }}"><i class="bx bx-right-arrow-alt"></i>Pending Users</a>
								</li>
								<li> <a href="{{ route('user.all') }}"><i class="bx bx-right-arrow-alt"></i>All Users </a>
								</li>
								
							</ul>
						</li>

						<li class="menu-label">Manage Site </li>
				 
						<li>
							<a href="javascript:;" class="has-arrow">
								<div class="parent-icon"><i class='bx bx-category'></i>
								</div>
								<div class="menu-title">Categories</div>
							</a>
							<ul>
								<li> <a href="{{ route('all.category') }}"><i class="bx bx-right-arrow-alt"></i>All Categories</a>
								</li>
								<li> <a href="{{ route('add.category') }}"><i class="bx bx-right-arrow-alt"></i>Add Category </a>
								</li>
								
							</ul>
						</li>
				

						<li>
							<a class="has-arrow" href="javascript:;">
								<div class="parent-icon"><i class='bx bx-category-alt'></i>
								</div>
								<div class="menu-title">Sub Categories</div>
							</a>
							<ul>
								<li> <a href="{{ route('all.subcategory') }}"><i class="bx bx-right-arrow-alt"></i>All SubCategories</a>
								</li>
								<li> <a href="{{ route('add.subcategory') }}"><i class="bx bx-right-arrow-alt"></i>Add SubCategory</a>
								</li>
								
							</ul>
						</li>
						<li>
							<a class="has-arrow" href="javascript:;">
								<div class="parent-icon"><i class="bx bx-repeat"></i>
								</div>
								<div class="menu-title">Sliders</div>
							</a>
							<ul>
								<li> <a href="{{ route('all.slider') }}"><i class="bx bx-right-arrow-alt"></i>All Sliders</a>
								</li>
								<li> <a href="{{ route('add.slider') }}"><i class="bx bx-right-arrow-alt"></i>Add Slider</a>
								</li>
								
							</ul>
						</li>


						<li>
							<a class="has-arrow" href="javascript:;">
								<div class="parent-icon"><i class="bx bx-cart"></i>
								</div>
								<div class="menu-title">Products</div>
							</a>
							<ul>
								<li> <a href="{{ route('all.product') }}"><i class="bx bx-right-arrow-alt"></i>All Products</a>
								</li>
								<li> <a href="{{ route('add.product') }}"><i class="bx bx-right-arrow-alt"></i>Add Product</a>
								</li>
								
							</ul>
						</li>

							<li>
								<a class="has-arrow" href="javascript:;">
									<div class="parent-icon"><i class='bx bx-message-square-edit'></i>
									</div>
									<div class="menu-title">Manage Order</div>
								</a>

								<ul>
									<li> <a href="{{ route('pending.order') }}"><i class="bx bx-right-arrow-alt"></i>Pending Order </a>
									</li>
									<li> <a href="{{ route('processing.order') }}"><i class="bx bx-right-arrow-alt"></i>Processing Order</a>
									</li>
									<li> <a href="{{ route('complete.order') }}"><i class="bx bx-right-arrow-alt"></i>Complete Order</a>
									</li>
								
								</ul>
							</li>
				<li>
					<a class="has-arrow" href="javascript:;">
						<div class="parent-icon"> <i class="bx bx-sitemap"></i>
						</div>
						<div class="menu-title">Site Info </div>
					</a>
					<ul>
						<li> <a href="{{ route('getsite.info') }}"><i class="bx bx-right-arrow-alt"></i>Get Site Info</a>
						</li>
						 
					</ul>
				</li>

				<li>
					<a href="{{ route('all.review') }}">
						<div class="parent-icon"><i class="bx bx-donate-blood"></i>
						</div>
						<div class="menu-title">Product Reviews</div>
					</a>
				</li>

				<li>
					<a href="{{ route('contact.message') }}">
						<div class="parent-icon"><i class="bx bx-message-detail"></i>
						</div>
						<div class="menu-title">Complaints/Feedbacks</div>
					</a>
				</li>

			</ul>
			<!--end navigation-->
		</div>