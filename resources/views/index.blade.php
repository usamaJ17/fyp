<!DOCTYPE html>
<html lang="en" class="no-js">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Brand Shield</title>
    <link href="https://fonts.googleapis.com/css?family=IBM+Plex+Sans:400,600" rel="stylesheet">
    <link rel="stylesheet" href="dist/css/style.css">
    <link rel="stylesheet" href="dist/css/form.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
	<script src="https://unpkg.com/animejs@3.0.1/lib/anime.min.js"></script>
    <script src="https://unpkg.com/scrollreveal@4.0.0/dist/scrollreveal.min.js"></script>
</head>
<body class="is-boxed has-animations">
    <div class="body-wrap">
        <header class="site-header">
            <div class="container">
                <div class="site-header-inner">
                    <div class="brand header-brand">
                        <h1 class="m-0">
							<a href="#">
								<img class="header-logo-image" src="dist/images/logo.png" alt="Logo" style="max-width: 20%;">
                            </a>
                        </h1>
                    </div>
                </div>
            </div>
        </header>

        <main>
            <section class="hero">
                <div class="container">
                    <div class="hero-inner">
						<div class="hero-copy">
	                        <h1 class="hero-title mt-0">Protect your brand, Secure your trust</h1>
	                        <p class="hero-paragraph">BrandShield: Your steadfast guardian in cyberspace, diligently preserving your brand's authenticity amidst digital threats. Leveraging advanced technologies, we foster trust, cultivate customer loyalty, and safeguard your financial interests, empowering your business to thrive with confidence in the digital arena.</p>
						</div>
						<div class="hero-figure anime-element">
							<svg class="placeholder" width="528" height="396" viewBox="0 0 528 396">
								<rect width="528" height="396" style="fill:transparent;" />
							</svg>
							<div class="hero-figure-box hero-figure-box-01" data-rotation="45deg"></div>
							<div class="hero-figure-box hero-figure-box-02" data-rotation="-45deg"></div>
							<div class="hero-figure-box hero-figure-box-03" data-rotation="0deg"></div>
							<div class="hero-figure-box hero-figure-box-04" data-rotation="-135deg"></div>
							<div class="hero-figure-box hero-figure-box-05"></div>
							<div class="hero-figure-box hero-figure-box-06"></div>
							<div class="hero-figure-box hero-figure-box-07"></div>
							<div class="hero-figure-box hero-figure-box-08" data-rotation="-22deg"></div>
							<div class="hero-figure-box hero-figure-box-09" data-rotation="-52deg"></div>
							<div class="hero-figure-box hero-figure-box-10" data-rotation="-50deg"></div>
						</div>
                    </div>
                </div>
            </section>

            <section class="features section">
                <div class="container">
					<div class="features-inner section-inner has-bottom-divider">
                        <div class="features-wrap">
                            <div class="feature text-center is-revealing">
                                <div class="feature-inner">
                                    <div class="feature-icon">
										<img src="dist/images/feature-icon-01.svg" alt="Feature 01">
                                    </div>
                                    <h4 class="feature-title mt-24">Protect your identity</h4>
                                    <p class="text-sm mb-0">BrandShield helps you protect your brand's digital identity. It warns you of any kind of impersonation that may exist in emails, thus protecting your digital identity.</p>
                                </div>
                            </div>
							<div class="feature text-center is-revealing">
                                <div class="feature-inner">
                                    <div class="feature-icon">
										<img src="dist/images/feature-icon-02.svg" alt="Feature 02">
                                    </div>
                                    <h4 class="feature-title mt-24">Secure your customer</h4>
                                    <p class="text-sm mb-0">BrandShield is your investment into your customer that will yield a long-term and strong customer-brand relationship. When your customers get to know that you're their protector, they won't be moving to your competitors anytime</p>
                                </div>
                            </div>
                            <div class="feature text-center is-revealing">
                                <div class="feature-inner">
                                    <div class="feature-icon">
										<img src="dist/images/feature-icon-03.svg" alt="Feature 03">
                                    </div>
                                    <h4 class="feature-title mt-24">Grow hassle free</h4>
                                    <p class="text-sm mb-0">Since you've protected your digital identity and customer, it seems like standing in a battle field and having protection on all sides, now you have to look forward to take your competitors head-on. Similarly, you and your customer are fully protected, and now your only motive is persistent growth</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="pricing section">
                <div class="container-sm">
                    <div class="pricing-inner section-inner">
                        <div class="pricing-header text-center">
                            <h2 class="section-title mt-0">Try It Now</h2>
                            <p class="section-paragraph mb-0">Upload email MIME File</p>
                        </div>
						<div class="pricing-tables-wrap">
                            <div class="pricing-table">
                                
                                    <div class="formbold-main-wrapper" style="padding: 0;">
                                        <!-- Author: FormBold Team -->
                                        <!-- Learn More: https://formbold.com -->
                                        <div class="formbold-form-wrapper" style="z-index: 1;">
                                            <form id="uploadForm" action="#" style="margin: 10px;">
                                                <h6 style="color: black;display:none" id="model_message"></h6>
                                                <div class="mb-6 pt-4">
                                                    <label class="formbold-form-label formbold-form-label-2">
                                                        Upload email MIME
                                                    </label>
                                                  
                                                    <div class="formbold-mb-5 formbold-file-input">
                                                        <input type="file" name="file" id="file" />
                                                        <label for="file">
                                                            <div>
                                                                <span class="formbold-drop-file"> Drop files here </span>
                                                                <span class="formbold-or"> Or </span>
                                                                <span class="formbold-browse"> Browse </span>
                                                            </div>
                                                        </label>
                                                    </div>
                                                </div>
                                                
                                                <div>
                                                    <button id="sendFileBtn" class="formbold-btn w-full" style="z-index: 1;">Send File</button>
                                                </div>
                                            </form>                                            
                                        </div>
                                      </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

			{{-- <section class="cta section">
				<div class="container">
					<div class="cta-inner section-inner">
						<h3 class="section-title mt-0">Still not convinced on buying?</h3>
						<div class="cta-cta">
							<a class="button button-primary button-wide-mobile" href="#">Get in touch</a>
						</div>
					</div>
				</div>
			</section> --}}
        </main>

        <footer class="site-footer">
            <div class="container">
                <div class="site-footer-inner">
                    <div class="brand footer-brand">
						<a href="#">
							<img class="header-logo-image" src="dist/images/logo.png"style="max-width: 15%;" alt="Logo">
						</a>
                    </div>
                    <div class="footer-copyright">&copy; 2024 Brand Shield, all rights reserved</div>
                </div>
            </div>
        </footer>
    </div>

    <script src="dist/js/main.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#sendFileBtn').click(function(e) {
                e.preventDefault();

                var formData = new FormData();
                formData.append('file', $('#file')[0].files[0]);
                var csrfToken = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/upload',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken // Include the CSRF token in the request headers
                    },
                    success: function(response) {
                        if(response.error){
                                Swal.fire({
                                title: response.head,
                                text: response.message,
                                icon: 'error',
                            });
                        }else{
                            Swal.fire({
                                icon: "success",
                                title: "Success",
                                text: "No brand impersonation detected",
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        // Handle error
                        console.error(error);
                    }
                });
            });
        });
    </script>
</body>
</html>
