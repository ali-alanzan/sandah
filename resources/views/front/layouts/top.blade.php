<!-- Header Top -->

<nav class="bg-dark-light py-3">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="d-flex align-items-center gap-2 text-white topbar-accerdits-title">
                    <span class="text">
                        @if( session('sess_lang_name') == "English" ) License No. 5 for the Financial Regulatory Authority @else ترخيص رقم 5 لهيئة الرقابة المالية  @endif
                    </span>
                    <span class="seperator"> | </span>
                    <span class="text">
                        @if( session('sess_lang_name') == "English" ) Contact Us: 15143 @else تواصل معنا 15143  @endif
                     </span>
                </div>
            </div>
            <div class="col-lg-6  d-none d-md-block">
                @if (
                    $global_setting->twitter != '' ||
                        $global_setting->facebook != '' ||
                        $global_setting->linkedin != '' ||
                        $global_setting->instagram != '' ||
                        $global_setting->youtube != '' ||
                        $global_setting->pinterest)
                    <ul class="nav gap-3 justify-content-center justify-content-md-end">
                        @if ($global_setting->facebook != '')
                            <li>
                                <a class="social-icon rounded-circle d-flex align-items-center justify-content-center fs-5"
                                    href="{{ $global_setting->facebook }}">
                                    <i class="fa-brands fa-facebook-f"></i>
                                </a>
                            </li>
                        @endif
                        @if ($global_setting->linkedin != '')
                            <li>
                                <a class="social-icon rounded-circle d-flex align-items-center justify-content-center fs-5"
                                    href="{{ $global_setting->linkedin }}">
                                    <i class="fa-brands fa-linkedin-in"></i>
                                </a>
                            </li>
                        @endif
                        
                        @if ($global_setting->youtube != '')
                            <li>
                                <a class="social-icon rounded-circle d-flex align-items-center justify-content-center fs-5"
                                    href="{{ $global_setting->youtube }}">
                                    <i class="fa-brands fa-youtube"></i>
                                </a>
                            </li>
                        @endif
                        
                        

                        @if ($global_setting->twitter != '')
                            <li>
                                <a class="social-icon rounded-circle d-flex align-items-center justify-content-center fs-5"
                                    href="{{ $global_setting->twitter }}">
                                    <i class="fa-brands fa-x-twitter"></i>
                                </a>
                            </li>
                        @endif

                        <!--<li>-->
                        <!--    <a class="social-icon rounded-circle d-flex align-items-center justify-content-center fs-5"-->
                        <!--        href="#">-->
                        <!--        <i class="fa-brands fa-threads"></i>-->
                        <!--    </a>-->
                        <!--</li>-->

                        @if ($global_setting->instagram != '')
                            <li>
                                <a class="social-icon rounded-circle d-flex align-items-center justify-content-center fs-5"
                                    href="{{ $global_setting->instagram }}">
                                    <i class="fa-brands fa-instagram"></i>
                                </a>
                            </li>
                        @endif
                        @if ($global_setting->pinterest != '')
                            <li>
                                <a class="social-icon rounded-circle d-flex align-items-center justify-content-center fs-5"
                                    href="{{ $global_setting->pinterest }}">
                                    <i class="fa-brands fa-pinterest-p"></i>
                                </a>
                            </li>
                        @endif
                        
                    </ul>
                @endif
            </div>
        </div>
    </div>
</nav>
