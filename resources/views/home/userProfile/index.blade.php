<x-master-layout>
<div class="content-area pb-1">
					<div class="profile-header mb-3">
						<div class="profile-header-cover img-cover bg-primary" style="height: 45px;"></div>
						<div class="profile-header-counters clearfix">
							<div class="container-fluid">
								<div class="float-xs-right">
									
								</div>
								<div class="float-xs-right">
									

								</div>
								<div class="float-xs-right">
								
								</div>
							</div>
						</div>
					</div>
					<div class="container-fluid" >
						<div class="row">
							<div class="col-sm-4 col-md-3">
								<div class="card profile-card" style="padding-top: 55px;">
									<div class="profile-avatar">
										<a href="{{asset('ProfileImages/'.$user->profile_photo_path)}}">
											<img src="{{asset('ProfileImages/thumbnils/'.$user->profile_photo_path)}}" alt="">
										</a>
									</div>
									<div class="card-block">
										<h4 class="mb-0-25">{{$user->name}}</h4>
                                        <h6 class="mb-0-25">{{$user->lastName}}</h6>
										<div class="text-muted mb-1">{{$user->utype}}</div>
                                        <!-- upload Profile Image -->
										@if($user->profile_photo_path == null)
                                        <div>
                                            <form action="{{\LaravelLocalization::localizeURL('userProfile/profileImage'.$user->id)}}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                                <input type="file" name="profile_image" id="profile_image" class="btn-outline-primary  waves-effect form-control" required>
                                                <button type="sumbmit" class="btn btn-outline-primary btn-block  waves-effect">{{\LaravelLocalization::transRoute('message.change_profile_image')}}</button>
                                            </form>
                                        </div>
										@else
                                        <!-- Remove Profile Image -->
                                       
										<a href="{{\LaravelLocalization::localizeURL('userProfile/deleteImage'.$user->id)}}" class="btn btn-danger btn-block btn-rounded waves-effect">{{\LaravelLocalization::transRoute('message.remove_profile_image')}}</a>
										@endif
									</div>
									<ul class="list-group">
										<a class="list-group-item" href="">
											<i class="ti-world mr-0-5"></i>(+93) {{$user->phone}}
										</a>
										<a class="list-group-item" href="">
											<i class="ti-email mr-0-5"></i> {{$user->email}}
										</a>
										
									</ul>
								</div>
								<div class="card">
									<div class="card-header text-uppercase"><b>{{\LaravelLocalization::transRoute('message.profile_information')}}</b></div>
									<div class="items-list">
										<div class="il-item">
											
												<div class="media">
													
													<div class="media-body">
														<h6 class="media-heading">{{\LaravelLocalization::transRoute('message.father_name')}}</h6>
														<span class="text-muted">{{$user->father}}</span>
													</div>
												</div>
												
											
										</div>
										<div class="il-item">
										
											<div class="media">
													
												<div class="media-body">
													<h6 class="media-heading">{{\LaravelLocalization::transRoute('message.grand_father_name')}}</h6>
													<span class="text-muted">{{$user->grandFather}}</span>
												</div>
											</div>
												
										</div>
										<div class="il-item">
											<div class="media">
												<div class="media-body">
													<h6 class="media-heading">{{\LaravelLocalization::transRoute('message.gender')}}</h6>
													<span class="text-muted">{{$user->gender}}</span>
												</div>
											</div>
										</div>
										<div class="il-item">
											<div class="media">
												<div class="media-body">
													<h6 class="media-heading">{{\LaravelLocalization::transRoute('message.main_address')}}</h6>
													@if($user->village_id != null)
														<span class="text-muted">
															<h6>Province: {{$user->main_village->district->province->name}}</h6>
															<h6>District: {{$user->main_village->district->name}}</h6> 
															<h6>Village: {{$user->main_village->village}}</h6> 
														</span>
													
													@endif 
													
												</div>
											</div>
										</div>
										<div class="il-item">
											<div class="media">
												<div class="media-body">
													<h6 class="media-heading">{{\LaravelLocalization::transRoute('message.current_address')}}</h6>
													@if($user->current_village_id != null)
														<span class="text-muted">
															<h6>Province: {{$user->current_village->district->name}}</h6>
															<h6>District: {{$user->current_village->district->name}}</h6> 
															<h6>Village: {{$user->current_village->village}}</h6> 
														</span>
													
													@endif 
													
												</div>
											</div>
										</div>
										<div class="il-item">
											<div class="media">
												<div class="media-body">
													<h6 class="media-heading">{{\LaravelLocalization::transRoute('message.birth_date')}}</h6>
														<span class="text-muted">
															{{$user->birth_date}} 
														</span>
												</div>
											</div>
										</div>
										@if($user->school_id != null)
											<div class="il-item">
												<div class="media">
													<div class="media-body">
														<h6 class="media-heading">{{\LaravelLocalization::transRoute('message.school')}}</h6>
															<span class="text-muted">
																{{$user->school->name}} 
															</span>
													</div>
												</div>
											</div>
										@endif
										@if($user->class_id != null)
											<div class="il-item">
												<div class="media">
													<div class="media-body">
														<h6 class="media-heading">{{\LaravelLocalization::transRoute('message.class')}}</h6>
															<span class="text-muted">
																{{$user->class->name}} 
															</span>
													</div>
												</div>
											</div>
										@endif
										
									</div>
									
								</div>
								
							</div>
							<div class="col-sm-8 col-md-9" >
								
								<div class="card mb-0">
									<ul class="nav nav-tabs nav-tabs-2 profile-tabs" role="tablist">
										<li class="nav-item">
											<a class="nav-link active" data-toggle="tab" href="#stream" role="tab">{{\LaravelLocalization::transRoute('message.user_information')}}</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#email" role="tab">{{\LaravelLocalization::transRoute('message.email')}}</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#password" role="tab">{{\LaravelLocalization::transRoute('message.password')}}</a>
										</li>
									</ul>
									<div class="tab-content">
										<div class="tab-pane active" id="stream" role="tabpanel">
											<div class="media stream-item">
												
												<div class="media-body">
												    <form class="form-material mb-1" action="{{\LaravelLocalization::localizeURL('userProfile/update'.$user->id)}}" method="POST">
                                                        @csrf
														<div class="card">
															<div class="card-header">{{\LaravelLocalization::transRoute('message.update_user_information')}}</div>
															<div class="card-body" style="padding: 10px;">
																<div class="row">
																	<div class="col-md-12">
																		<div class="col-md-6">
																			<div class="form-group">
																				<div class="input-group">
																					<div class="input-group-addon text-primary"><i class="ti-user"></i></div>
																					<input type="text" name="name" id="name" class="form-control" value="{{$user->name}}">
																				</div>
																			</div>
																			
																		</div>
																		<div class="col-md-6">
																		<div class="form-group">
																				<div class="input-group">
																					<div class="input-group-addon text-primary"><i class="ti-user"></i></div>
																					<input type="text" name="lastname" id="lastname" class="form-control" value="{{$user->lastName}}">
																				</div>
																			</div>
																		</div>
																	</div>
																</div>
																<div class="row">
																	<div class="col-md-12">
																		<div class="col-md-6">
																			<div class="form-group">
																				<div class="input-group">
																					<div class="input-group-addon text-primary"><i class="ti-user"></i></div>
																					<input type="text" name="father" id="father" class="form-control" value="{{$user->father}}">
																				</div>
																			</div>
																			
																		</div>
																		<div class="col-md-6">
																		<div class="form-group">
																				<div class="input-group">
																					<div class="input-group-addon text-primary"><i class="ti-user"></i></div>
																					<input type="text" name="grandFather" id="grandFather" class="form-control" value="{{$user->grandFather}}">
																				</div>
																			</div>
																		</div>
																	</div>
																</div>
																<div class="row">
																	<div class="col-md-12">
																		<div class="col-md-6">
																			<div class="form-group">
																				<div class="input-group">
																					<div class="input-group-addon text-primary"><i class="ti-user"></i></div>
																				
																					<label class="form-check-inline">
																						<input class="form-check-input" type="radio" name="gender" id="male" value="Male" {{ $user->gender == "Male" ? "checked": ""}}> {{\LaravelLocalization::transRoute('message.male')}}
																					</label>
																				
																					<label class="form-check-inline">
																						<input class="form-check-input" type="radio" name="gender" id="female" value="Female" {{ $user->gender == "Female" ? "checked": ""}}> {{\LaravelLocalization::transRoute('message.female')}}
																					</label>
																				
																				
																				</div>
																			</div>
																		</div>
																		<div class="col-md-6">
																			<div class="form-group">
																				<div class="input-group">
																					<div class="input-group-addon text-primary"><i class="ti-user"></i></div>
																					<input type="number" name="phone" id="phone" class="form-control" value="{{$user->phone}}"   placeholder=" 7xxxxxxxx">

																				
																				</div>
																			</div>
																		</div>
																	</div>
																</div>
																<!-- Address Parts -->
																<!-- Main Address -->
																<div class="box" style="padding: 10px;">
																	<div class="row box-header">
																		<div class="col-md-12">
																			<div class="col-md-12">
																				{{\LaravelLocalization::transRoute('message.main_address')}}

																			</div>
																		</div>
																	</div>
																	<div class="row">
																		<div class="col-md-12">
																			<div class="col-md-4">
																				<div class="form-group">
																					<div class="input-group">
																						<label for="province">{{\LaravelLocalization::transRoute('message.province_name')}} </label>
																						<select name="province" id="province" class="form-control" onchange="get_user_district()">
																						@if($user->village_id != null)
																							<option value="{{$user->main_village->district->province->id}}">{{$user->main_village->district->province->name}}</option>
																						@else
																							<option value="">{{\LaravelLocalization::transRoute('message.select_province')}}</option>
																						@endif  
																						@foreach($provinces as $province)
																								<option value="{{$province->id}}">{{$province->name}}</option>
																						@endforeach
																						</select>
																					</div>
																				</div>
																			</div>
																			<div class="col-md-4">
																				<div class="form-group">
																					<div class="input-group">
																						<label for="district">{{\LaravelLocalization::transRoute('message.district_name')}} </label>
																						<select name="district" id="district" class="form-control" onchange="get_userProfile_village()">
																						@if($user->village_id != null)
																							<option value="{{$user->main_village->district->id}}">{{$user->main_village->district->name}}</option>
																						
																						@endif  
																					
																						</select>
																					</div>
																				</div>
																			</div>
																			<div class="col-md-4">
																				<div class="form-group">
																					<div class="input-group">
																						<label for="village">{{\LaravelLocalization::transRoute('message.village_name')}} </label>
																						<select name="village" id="village" class="form-control">
																						@if($user->village_id != null)
																							<option value="{{$user->main_village->id}}">{{$user->main_village->village}}</option>
																						
																						@endif 

																						
																						</select>
																					</div>
																				</div>
																			</div>
																		
																		</div>
																	</div>
																</div>
																<!-- Current Address -->
																<div class="box" style="padding: 10px;">
																	<div class="row">
																		<div class="row box-header">
																		<div class="col-md-12">
																			<div class="col-md-12">
																				{{\LaravelLocalization::transRoute('message.current_address')}}

																			</div>
																		</div>
																		</div>
																		<div class="col-md-12">
																			<div class="col-md-4">
																				<div class="form-group">
																					<div class="input-group">
																						<label for="province">{{\LaravelLocalization::transRoute('message.province_name')}} </label>
																						<select name="current_province" id="current_province" class="form-control" onchange="get_userProfile_current_district()">
																						@if($user->current_village_id != null)
																							<option value="{{$user->current_village->district->province->id}}">{{$user->current_village->district->province->name}}</option>
																						@else
																							<option value="">Select Province</option>
																						@endif
																						@foreach($provinces as $province)
																								<option value="{{$province->id}}">{{$province->name}}</option>
																						@endforeach
																						</select>
																					</div>
																				</div>
																			</div>
																			<div class="col-md-4">
																				<div class="form-group">
																					<div class="input-group">
																						<label for="current_district">{{\LaravelLocalization::transRoute('message.district_name')}} </label>
																						<select name="current_district" id="current_district" class="form-control" onchange="get_userProfile_current_village()">
																						@if($user->current_village_id != null)
																						<option value="{{$user->current_village->district->id}}">{{$user->current_village->district->name}}</option>

																						@endif 
																						</select>
																					</div>
																				</div>
																			</div>
																			<div class="col-md-4">
																				<div class="form-group">
																					<div class="input-group">
																						<label for="current_village">{{\LaravelLocalization::transRoute('message.village_name')}} </label>
																						<select name="current_village" id="current_village" class="form-control">
																						@if($user->current_village_id != null)
																						<option value="{{$user->current_village->district->id}}">{{$user->current_village->village}}</option>

																						@else
																							<option value="">{{\LaravelLocalization::transRoute('message.select_village')}}</option>
																						@endif
																						</select>
																					</div>
																				</div>
																			</div>
																		
																		</div>
																	</div>
																</div>


															</div>
														</div>
														<div class="card-footer">
															<div class="col-md-12">
																<div class="col-md-10"></div>
																<div class="col-md-2">
																	<button type="submit" class="btn btn-success btn-block"><i class="fa fa-save"> {{\LaravelLocalization::transRoute('message.save')}}</i></button>
																</div>
															</div>
														</div>
													</form>
												</div>
											</div>
										</div>
										<div class="tab-pane card-block" id="email" role="tabpanel">
											<div class="media">
												<div class="media-body">
													<div class="card">
														<div class="card-header">{{\LaravelLocalization::transRoute('message.update_email_address')}}</div>
														<form class="form-material mb-1" action="{{\LaravelLocalization::localizeURL('userProfile/email'.$user->id)}}" method="POST">
															@csrf
															<div class="card-body" style="padding: 10px;">
																<div class="row">
																	<div class="col-md-12">
																		<div class="col-md-6">
																			<div class="form-group">
																				<div class="input-group">
																					<div class="input-group-addon text-primary"><i class="ti-email"></i></div>
																						<input type="email" name="email" id="email" class="form-control" value="{{$user->email}}" placeholdere="{{\LaravelLocalization::transRoute('message.email')}}" required>
																					</div>
																				</div>
																			</div>
																		</div>
																	</div>
																</div>
															<div class="card-footer">
																<div class="col-md-10"></div>
																<div class="col-md-2">
																	<button type="submit" class="btn btn-success btn-block"><i class="fa fa-save"></i> {{\LaravelLocalization::transRoute('message.save')}}</button>
																</div>
															</div>
														</form>
													</div>
												</div>
											</div>
										</div>
										<div class="tab-pane card-block" id="password" role="tabpanel">
										<div class="media stream-item">
												
												<div class="media-body">
												    <form class="form-material mb-1" action="{{\LaravelLocalization::localizeURL('userProfile/password'.$user->id)}}" method="POST">
                                                        @csrf
														<div class="card">
															<div class="card-header">{{\LaravelLocalization::transRoute('message.update_password')}}</div>
															<div class="card-body" style="padding: 10px;">
																<div class="row">
																	<div class="col-md-12">
																		<div class="col-md-6">
																			<div class="form-group">
																				<div class="input-group">
																					<label for="old_password">{{\LaravelLocalization::transRoute('message.old_password')}}</label>
																					<div class="input-group-addon text-primary"><i class="ti-key"></i></div>
																					<input type="password" name="old_password" id="old_password" class="form-control" placeholder="********">
																				</div>
																			</div>
																			
																		</div>
																		
																	</div>
																</div>
																<div class="row">
																	<div class="col-md-12">
																		<div class="col-md-6">
																			<div class="form-group">
																				<div class="input-group">
																					<label for="password">{{\LaravelLocalization::transRoute('message.new_password')}}</label>
																					<div class="input-group-addon text-primary"><i class="ti-key"></i></div>
																					<input type="password" name="password" id="password" class="form-control" placeholder="********">
																				</div>
																			</div>
																			
																		</div>
																		<div class="col-md-6">
																		<div class="form-group">
																				<div class="input-group">
																					<label for="password_confirmation">{{\LaravelLocalization::transRoute('message.confirm_password')}}</label>
																					<div class="input-group-addon text-primary"><i class="ti-key"></i></div>
																					<input type="password" name="password_confirmation" id="password_confirmation" class="form-control"placeholder="********" >
																				</div>
																			</div>
																		</div>
																	</div>
																</div>
																
																
																

															</div>
														</div>
														<div class="card-footer">
															<div class="col-md-12">
																<div class="col-md-10"></div>
																<div class="col-md-2">
																	<button type="submit" class="btn btn-success btn-block"><i class="fa fa-save"> {{\LaravelLocalization::transRoute('message.save')}}</i></button>
																</div>
															</div>
														</div>
													</form>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>


@include('home.userProfile.script')
</x-master-layout>