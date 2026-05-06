@extends('layouts.app')

@section('content')

			<!-- Page Wrapper -->
            <div class="page-wrapper">
			
				<!-- Page Content -->
                <div class="content container-fluid">
				
					<!-- Page Header -->
					<div class="page-header">
						<div class="row">
							<div class="col-sm-12">
								<h3 class="page-title">Leads</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="admin-dashboard.html">Dashboard</a></li>
									<li class="breadcrumb-item active">Leads</li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /Page Header -->
					
					<div class="row">
						<div class="col-md-12">
							<div class="table-responsive">
								<table class="table table-striped table-nowrap custom-table mb-0 datatable">
									<thead>
										<tr>
											<th>#</th>
											<th>Lead Name</th>
											<th>Email</th>
											<th>Phone</th>
											<th>Project</th>
											<th>Assigned Staff</th>
											<th>Status</th>
											<th>Created</th>
											<th class="text-end">Actions</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td>1</td>
											<td>
												<h2 class="table-avatar">
													<a href="#" class="avatar"><img src="assets/img/profiles/avatar-11.jpg" alt="User Image"></a>
													<a href="#">Wilmer Deluna</a>
												</h2>
											</td>
											<td><a href="https://smarthr.dreamstechnologies.com/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="12657b7e7f776076777e677c7352776a737f627e773c717d7f">[email&#160;protected]</a></td>
											<td>9876543210</td>
											<td><a href="project-view.html">Hospital Administration</a></td>
											<td>
												<ul class="team-members">
													<li>
														<a href="#" title="John Doe" data-bs-toggle="tooltip"><img src="assets/img/profiles/avatar-02.jpg" alt="User Image"></a>
													</li>
													<li>
														<a href="#" title="Richard Miles" data-bs-toggle="tooltip"><img src="assets/img/profiles/avatar-09.jpg" alt="User Image"></a>
													</li>
													<li class="dropdown avatar-dropdown">
														<a href="#" class="all-users dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">+15</a>
														<div class="dropdown-menu dropdown-menu-right">
															<div class="avatar-group">
																<a class="avatar avatar-xs" href="#">
																	<img src="assets/img/profiles/avatar-02.jpg" alt="User Image">
																</a>
																<a class="avatar avatar-xs" href="#">
																	<img src="assets/img/profiles/avatar-09.jpg" alt="User Image">
																</a>
																<a class="avatar avatar-xs" href="#">
																	<img src="assets/img/profiles/avatar-10.jpg" alt="User Image">
																</a>
																<a class="avatar avatar-xs" href="#">
																	<img src="assets/img/profiles/avatar-05.jpg" alt="User Image">
																</a>
																<a class="avatar avatar-xs" href="#">
																	<img src="assets/img/profiles/avatar-11.jpg" alt="User Image">
																</a>
																<a class="avatar avatar-xs" href="#">
																	<img src="assets/img/profiles/avatar-12.jpg" alt="User Image">
																</a>
																<a class="avatar avatar-xs" href="#">
																	<img src="assets/img/profiles/avatar-13.jpg" alt="User Image">
																</a>
																<a class="avatar avatar-xs" href="#">
																	<img src="assets/img/profiles/avatar-01.jpg" alt="User Image">
																</a>
																<a class="avatar avatar-xs" href="#">
																	<img src="assets/img/profiles/avatar-16.jpg" alt="User Image">
																</a>
															</div>
															<div class="avatar-pagination">
																<ul class="pagination">
																	<li class="page-item">
																		<a class="page-link" href="#" aria-label="Previous">
																			<span aria-hidden="true">«</span>
																			<span class="visually-hidden">Previous</span>
																		</a>
																	</li>
																	<li class="page-item"><a class="page-link" href="#">1</a></li>
																	<li class="page-item"><a class="page-link" href="#">2</a></li>
																	<li class="page-item">
																		<a class="page-link" href="#" aria-label="Next">
																			<span aria-hidden="true">»</span>
																		<span class="visually-hidden">Next</span>
																		</a>
																	</li>
																</ul>
															</div>
														</div>
													</li> 
												</ul>
											</td>
											<td><span class="badge bg-inverse-success">Working</span></td>
											<td>10 hours ago</td>
											<td class="text-end">
												<div class="dropdown dropdown-action">
													<a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
													<div class="dropdown-menu dropdown-menu-right">
														<a class="dropdown-item" href="#"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
														<a class="dropdown-item" href="#"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</a>
													</div>
												</div>
											</td>
										</tr>
										<tr>
											<td>2</td>
											<td>
												<h2 class="table-avatar">
													<a href="#" class="avatar"><img src="assets/img/profiles/avatar-01.jpg" alt="User Image"></a>
													<a href="#">Lesley Grauer</a>
												</h2>
											</td>
											<td><a href="https://smarthr.dreamstechnologies.com/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="d4b8b1a7b8b1adb3a6b5a1b1a694b1acb5b9a4b8b1fab7bbb9">[email&#160;protected]</a></td>
											<td>9876543210</td>
											<td><a href="project-view.html">Video Calling App</a></td>
											<td>
												<ul class="team-members">
													<li>
														<a href="#" title="John Doe" data-bs-toggle="tooltip"><img src="assets/img/profiles/avatar-02.jpg" alt="User Image"></a>
													</li>
													<li>
														<a href="#" title="Richard Miles" data-bs-toggle="tooltip"><img src="assets/img/profiles/avatar-09.jpg" alt="User Image"></a>
													</li>
													<li>
														<a href="#" class="all-users">+15</a>
													</li>
												</ul>
											</td>
											<td><span class="badge bg-inverse-success">Working</span></td>
											<td>5 Mar 2019</td>
											<td class="text-end">
												<div class="dropdown dropdown-action">
													<a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
													<div class="dropdown-menu dropdown-menu-right">
														<a class="dropdown-item" href="#"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
														<a class="dropdown-item" href="#"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</a>
													</div>
												</div>
											</td>
										</tr>
										<tr>
											<td>3</td>
											<td>
												<h2 class="table-avatar">
													<a href="#" class="avatar"><img src="assets/img/profiles/avatar-16.jpg" alt="User Image"></a>
													<a href="#">Jeffery Lalor</a>
												</h2>
											</td>
											<td><a href="https://smarthr.dreamstechnologies.com/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="8fe5eae9e9eafdf6e3eee3e0fdcfeaf7eee2ffe3eaa1ece0e2">[email&#160;protected]</a></td>
											<td>9876543210</td>
											<td><a href="project-view.html">Office Management</a></td>
											<td>
												<ul class="team-members">
													<li>
														<a href="#" title="John Doe" data-bs-toggle="tooltip"><img src="assets/img/profiles/avatar-02.jpg" alt="User Image"></a>
													</li>
													<li>
														<a href="#" title="Richard Miles" data-bs-toggle="tooltip"><img src="assets/img/profiles/avatar-09.jpg" alt="User Image"></a>
													</li>
													<li>
														<a href="#" class="all-users">+15</a>
													</li>
												</ul>
											</td>
											<td><span class="badge bg-inverse-success">Working</span></td>
											<td>27 Feb 2019</td>
											<td class="text-end">
												<div class="dropdown dropdown-action">
													<a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
													<div class="dropdown-menu dropdown-menu-right">
														<a class="dropdown-item" href="#"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
														<a class="dropdown-item" href="#"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</a>
													</div>
												</div>
											</td>
										</tr>
										<tr>
											<td>4</td>
											<td>
												<h2 class="table-avatar">
													<a href="#" class="avatar"><img src="assets/img/profiles/avatar-11.jpg" alt="User Image"></a>
													<a href="#">Wilmer Deluna</a>
												</h2>
											</td>
											<td><a href="https://smarthr.dreamstechnologies.com/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="b9ced0d5d4dccbdddcd5ccd7d8f9dcc1d8d4c9d5dc97dad6d4">[email&#160;protected]</a></td>
											<td>9876543210</td>
											<td><a href="project-view.html">Hospital Administration</a></td>
											<td>
												<ul class="team-members">
													<li>
														<a href="#" title="John Doe" data-bs-toggle="tooltip"><img src="assets/img/profiles/avatar-02.jpg" alt="User Image"></a>
													</li>
													<li>
														<a href="#" title="Richard Miles" data-bs-toggle="tooltip"><img src="assets/img/profiles/avatar-09.jpg" alt="User Image"></a>
													</li>
													<li>
														<a href="#" class="all-users">+15</a>
													</li>
												</ul>
											</td>
											<td><span class="badge bg-inverse-success">Working</span></td>
											<td>10 hours ago</td>
											<td class="text-end">
												<div class="dropdown dropdown-action">
													<a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
													<div class="dropdown-menu dropdown-menu-right">
														<a class="dropdown-item" href="#"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
														<a class="dropdown-item" href="#"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</a>
													</div>
												</div>
											</td>
										</tr>
										<tr>
											<td>5</td>
											<td>
												<h2 class="table-avatar">
													<a href="#" class="avatar"><img src="assets/img/profiles/avatar-01.jpg" alt="User Image"></a>
													<a href="#">Lesley Grauer</a>
												</h2>
											</td>
											<td><a href="https://smarthr.dreamstechnologies.com/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="a6cac3d5cac3dfc1d4c7d3c3d4e6c3dec7cbd6cac388c5c9cb">[email&#160;protected]</a></td>
											<td>9876543210</td>
											<td><a href="project-view.html">Video Calling App</a></td>
											<td>
												<ul class="team-members">
													<li>
														<a href="#" title="John Doe" data-bs-toggle="tooltip"><img src="assets/img/profiles/avatar-02.jpg" alt="User Image"></a>
													</li>
													<li>
														<a href="#" title="Richard Miles" data-bs-toggle="tooltip"><img src="assets/img/profiles/avatar-09.jpg" alt="User Image"></a>
													</li>
													<li>
														<a href="#" class="all-users">+15</a>
													</li>
												</ul>
											</td>
											<td><span class="badge bg-inverse-success">Working</span></td>
											<td>5 Mar 2019</td>
											<td class="text-end">
												<div class="dropdown dropdown-action">
													<a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
													<div class="dropdown-menu dropdown-menu-right">
														<a class="dropdown-item" href="#"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
														<a class="dropdown-item" href="#"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</a>
													</div>
												</div>
											</td>
										</tr>
										<tr>
											<td>6</td>
											<td>
												<h2 class="table-avatar">
													<a href="#" class="avatar"><img src="assets/img/profiles/avatar-16.jpg" alt="User Image"></a>
													<a href="#">Jeffery Lalor</a>
												</h2>
											</td>
											<td><a href="https://smarthr.dreamstechnologies.com/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="b8d2dddededdcac1d4d9d4d7caf8ddc0d9d5c8d4dd96dbd7d5">[email&#160;protected]</a></td>
											<td>9876543210</td>
											<td><a href="project-view.html">Office Management</a></td>
											<td>
												<ul class="team-members">
													<li>
														<a href="#" title="John Doe" data-bs-toggle="tooltip"><img src="assets/img/profiles/avatar-02.jpg" alt="User Image"></a>
													</li>
													<li>
														<a href="#" title="Richard Miles" data-bs-toggle="tooltip"><img src="assets/img/profiles/avatar-09.jpg" alt="User Image"></a>
													</li>
													<li>
														<a href="#" class="all-users">+15</a>
													</li>
												</ul>
											</td>
											<td><span class="badge bg-inverse-success">Working</span></td>
											<td>27 Feb 2019</td>
											<td class="text-end">
												<div class="dropdown dropdown-action">
													<a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
													<div class="dropdown-menu dropdown-menu-right">
														<a class="dropdown-item" href="#"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
														<a class="dropdown-item" href="#"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</a>
													</div>
												</div>
											</td>
										</tr>
										<tr>
											<td>7</td>
											<td>
												<h2 class="table-avatar">
													<a href="#" class="avatar"><img src="assets/img/profiles/avatar-11.jpg" alt="User Image"></a>
													<a href="#">Wilmer Deluna</a>
												</h2>
											</td>
											<td><a href="https://smarthr.dreamstechnologies.com/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="c4b3ada8a9a1b6a0a1a8b1aaa584a1bca5a9b4a8a1eaa7aba9">[email&#160;protected]</a></td>
											<td>9876543210</td>
											<td><a href="project-view.html">Hospital Administration</a></td>
											<td>
												<ul class="team-members">
													<li>
														<a href="#" title="John Doe" data-bs-toggle="tooltip"><img src="assets/img/profiles/avatar-02.jpg" alt="User Image"></a>
													</li>
													<li>
														<a href="#" title="Richard Miles" data-bs-toggle="tooltip"><img src="assets/img/profiles/avatar-09.jpg" alt="User Image"></a>
													</li>
													<li>
														<a href="#" class="all-users">+15</a>
													</li>
												</ul>
											</td>
											<td><span class="badge bg-inverse-success">Working</span></td>
											<td>10 hours ago</td>
											<td class="text-end">
												<div class="dropdown dropdown-action">
													<a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
													<div class="dropdown-menu dropdown-menu-right">
														<a class="dropdown-item" href="#"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
														<a class="dropdown-item" href="#"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</a>
													</div>
												</div>
											</td>
										</tr>
										<tr>
											<td>8</td>
											<td>
												<h2 class="table-avatar">
													<a href="#" class="avatar"><img src="assets/img/profiles/avatar-01.jpg" alt="User Image"></a>
													<a href="#">Lesley Grauer</a>
												</h2>
											</td>
											<td><a href="https://smarthr.dreamstechnologies.com/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="86eae3f5eae3ffe1f4e7f3e3f4c6e3fee7ebf6eae3a8e5e9eb">[email&#160;protected]</a></td>
											<td>9876543210</td>
											<td><a href="project-view.html">Video Calling App</a></td>
											<td>
												<ul class="team-members">
													<li>
														<a href="#" title="John Doe" data-bs-toggle="tooltip"><img src="assets/img/profiles/avatar-02.jpg" alt="User Image"></a>
													</li>
													<li>
														<a href="#" title="Richard Miles" data-bs-toggle="tooltip"><img src="assets/img/profiles/avatar-09.jpg" alt="User Image"></a>
													</li>
													<li>
														<a href="#" class="all-users">+15</a>
													</li>
												</ul>
											</td>
											<td><span class="badge bg-inverse-success">Working</span></td>
											<td>5 Mar 2019</td>
											<td class="text-end">
												<div class="dropdown dropdown-action">
													<a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
													<div class="dropdown-menu dropdown-menu-right">
														<a class="dropdown-item" href="#"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
														<a class="dropdown-item" href="#"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</a>
													</div>
												</div>
											</td>
										</tr>
										<tr>
											<td>9</td>
											<td>
												<h2 class="table-avatar">
													<a href="#" class="avatar"><img src="assets/img/profiles/avatar-16.jpg" alt="User Image"></a>
													<a href="#">Jeffery Lalor</a>
												</h2>
											</td>
											<td><a href="https://smarthr.dreamstechnologies.com/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="79131c1f1f1c0b00151815160b391c01181409151c571a1614">[email&#160;protected]</a></td>
											<td>9876543210</td>
											<td><a href="project-view.html">Office Management</a></td>
											<td>
												<ul class="team-members">
													<li>
														<a href="#" title="John Doe" data-bs-toggle="tooltip"><img src="assets/img/profiles/avatar-02.jpg" alt="User Image"></a>
													</li>
													<li>
														<a href="#" title="Richard Miles" data-bs-toggle="tooltip"><img src="assets/img/profiles/avatar-09.jpg" alt="User Image"></a>
													</li>
													<li>
														<a href="#" class="all-users">+15</a>
													</li>
												</ul>
											</td>
											<td><span class="badge bg-inverse-success">Working</span></td>
											<td>27 Feb 2019</td>
											<td class="text-end">
												<div class="dropdown dropdown-action">
													<a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
													<div class="dropdown-menu dropdown-menu-right">
														<a class="dropdown-item" href="#"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
														<a class="dropdown-item" href="#"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</a>
													</div>
												</div>
											</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div>
                </div>
				<!-- /Page Content -->
				
            </div>
			<!-- /Page Wrapper -->

@endsection