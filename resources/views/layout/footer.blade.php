		<!-- Footer -->
			<footer class="footer mt-5">
				
				<!-- Footer Top -->
				<div class="footer-top">
					<div class="container-fluid">
						<div class="row">
							<div class="col-lg-5 col-md-6">
							
								<!-- Footer Widget -->
								<div class="footer-widget footer-about">
									<div class="footer-logo">
								<h1 class="text-white">@if(isset($websiteSettings)) {{$websiteSettings->website_name}}	 @else CARE @endif	</h1>
									</div>
									<div class="footer-about-content">
   <p>We are committed to providing comprehensive healthcare services with compassion, advanced technology, and a focus on patient well-being. Your health is our top priority.</p>										<div class="social-icon">
											<ul>
												<li>
													<a href="https://www.facebook.com/maheen.shahzad.507439/" target="_blank"><i class="fab fa-facebook-f"></i> </a>
												</li>
												<li>
													<a href="https://wa.me/923102235811" target="_blank"><i class="fab fa-whatsapp"></i> </a>
												</li>
												<li>
													<a href="https://www.linkedin.com/in/maheen-shahzad-139b7a373/" target="_blank"><i class="fab fa-linkedin-in"></i></a>
												</li>
												<li>
													<a href="https://www.instagram.com/maheenshahzad972/" target="_blank"><i class="fab fa-instagram"></i></a>
												</li>
												<li>
													<a href="{{url('/')}}" target="_blank"><i class="fab fa-dribbble"></i> </a>
												</li>
											</ul>
										</div>
									</div>
								</div>
								<!-- /Footer Widget -->
								
							</div>
							@if(!session()->has('userid') && !session()->has('doctorid'))
		<div class="col-lg-3 col-md-6 ">
							
								<!-- Footer Widget -->
								<div class="footer-widget footer-menu">
									<h2 class="footer-title">For Users</h2>
									<ul>
										<li><a href="/#section-specialities"><i class="fas fa-angle-double-right"></i>Clinic and Specialities</a></li>
					
										<li><a href="/#search"><i class="fas fa-angle-double-right"></i> Search Doctor</a></li>
										<li><a href="login"><i class="fas fa-angle-double-right"></i>Login</a></li>
										<li><a href="register"><i class="fas fa-angle-double-right"></i> register</a></li>
									</ul>
								</div>
								<!-- /Footer Widget -->
								
							</div>




@endif



@if(session()->has('userid'))
							<div class="col-lg-3 col-md-6">
					
								<!-- Footer Widget -->
								<div class="footer-widget footer-menu">
									<h2 class="footer-title">For Patients</h2>
									<ul>
																			<li><a href="/#search"><i class="fas fa-angle-double-right"></i> Search Doctor</a></li>

										<li><a href="favorities"><i class="fas fa-angle-double-right"></i> Favourites</a></li>
										<li><a href="profilesettings"><i class="fas fa-angle-double-right"></i> Profile Settings</a></li>
										<li><a href="/#section-doctor"><i class="fas fa-angle-double-right"></i> Booking</a></li>
										<li><a href="patientdashboard"><i class="fas fa-angle-double-right"></i> Patient Dashboard</a></li>
									</ul>
								</div>
								<!-- /Footer Widget -->
								
							</div>

							@endif
							
							@if(session()->has('doctorid'))
							<div class="col-lg-3 col-md-6">
							
								<!-- Footer Widget -->
								<div class="footer-widget footer-menu">
									<h2 class="footer-title">For Doctors</h2>
									<ul>
										<li><a href="appointments"><i class="fas fa-angle-double-right"></i> Appointments</a></li>
					
										<li><a href="{{url('doctorprofilesettings' , session()->get('doctorid'))}}"><i class="fas fa-angle-double-right"></i> Profile Settings</a></li>
										<li><a href="scheduletimings"><i class="fas fa-angle-double-right"></i> Schedule Timings</a></li>
										<li><a href="doctordashboard"><i class="fas fa-angle-double-right"></i> Doctor Dashboard</a></li>
									</ul>
								</div>
								<!-- /Footer Widget -->
								
							</div>
							@endif
							<div class="col-lg-3 col-md-6">
							
								<!-- Footer Widget -->
								<div class="footer-widget footer-contact">
									<h2 class="footer-title">Contact Us</h2>
									<div class="footer-contact-info">
										<div class="footer-address">
											<span><i class="fas fa-map-marker-alt"></i></span>
										<p>Plot # 123, Main Shaheed-e-Millat Road,<br> Karachi, Sindh, Pakistan</p>

										</div>
										<p>
											<i class="fas fa-phone-alt"></i>
			@if(isset($websiteSettings)) {{$websiteSettings->Hospital_contact_number}}	 @else 13153695943 @endif	</p>

										</p>
										<p class="mb-0">
											<i class="fas fa-envelope"></i>
									care@example.com
										</p>
									</div>
								</div>
								<!-- /Footer Widget -->
								
							</div>
							
						</div>
					</div>
				</div>
				<!-- /Footer Top -->
				
				<!-- Footer Bottom -->
                <div class="footer-bottom">
					<div class="container-fluid">
					
				<!-- Copyright -->
						<div class="copyright">
							<div class="row">
								<div class="col-md-6 col-lg-6">
									
								</div>
								<div class="col-md-6 col-lg-6">
								
									<!-- Copyright Menu -->
									<div class="copyright-menu">
										<ul class="policy-menu">
											<li><a href="termsandconditions">Terms and Conditions</a></li>
											<li><a href="privacypolicy">Policy</a></li>
										</ul>
									</div>
									<!-- /Copyright Menu -->
									
								</div>
							</div>
						</div>
						<!-- /Copyright -->
						
					</div>
				</div>
				<!-- /Footer Bottom -->
				
			</footer>
			<!-- /Footer -->
		   
	   </div>
	   <!-- /Main Wrapper -->
	  
		<!-- jQuery -->
		<script src="{{asset('assets/js/jquery.min.js')}}"></script>
		
		<!-- Bootstrap Core JS -->
		<script src="{{asset('assets/js/popper.min.js')}}"></script>
		<script src="{{asset('assets/js/bootstrap.min.js')}}"></script>
		
		<!-- Slick JS -->
		<script src="{{asset('assets/js/slick.js')}}"></script>
			<!-- Sticky Sidebar JS -->
        <script src="{{asset('assets/plugins/theia-sticky-sidebar/ResizeSensor.js')}}"></script>
        <script src="{{asset('assets/plugins/theia-sticky-sidebar/theia-sticky-sidebar.js')}}"></script>
		<!-- Custom JS -->
		<script src="{{asset('assets/js/script.js')}}"></script>
				<!-- Profile Settings JS -->
		<script src="{{asset('assets/js/profile-settings.js')}}"></script>







		

		
		<!-- Select2 JS -->
		<script src="{{asset('assets/plugins/select2/js/select2.min.js"></script>
		
	
		
		
		<!-- Profile Settings JS -->
		<script src="{{asset('assets/js/profile-settings.js"></script>












	</body>
















</html>	  
		
		
		
		

	
		
	
		
		
		
	