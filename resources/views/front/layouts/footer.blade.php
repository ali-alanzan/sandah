<div class="bg-footer-light py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-3"> 
                <img class="w-75" src="{{ url('assets/images/log.png') }}" alt="" />
            </div>

            <div class="col-lg-3">
                <h5 class="text-light">
                    @if( session('sess_lang_name') == "English" ) Our services @else خدماتنا @endif
                </h5>

                <ul class="p-0">
                    @php
                        $portfolios = \App\Models\Portfolio::orderBy('id','desc')->get();
                    @endphp
                    @foreach ($portfolios as $index => $portfolio)
                        <li><a class="text-light" href="/portfolio/{{$portfolio->id}}">{{ translateField($portfolio->name) }}</a></li>
                    @endforeach
                    
                    
                </ul>
            </div>

            <div class="col-lg-3">
                <h5 class="text-light">
                    @if( session('sess_lang_name') == "English" ) Our Company Links @else روابط شركتنا @endif
                </h5>

                <ul class="p-0 w-50 d-flex flex-wrap align-items-center justify-content-between">
                    <li class="w-100 mb-2"><a class="text-light" href="{{ route('portfolios') }}">
                         @if( session('sess_lang_name') == "English" ) Financing Programs @else برامج التمويل @endif
                     </a></li>
                    <li class="w-100 mb-2"><a class="text-light" href="{{ route('services') }}">
                        @if( session('sess_lang_name') == "English" ) Success Stories @else قصص النجاح @endif
                     </a></li>
                    <li class="w-100 mb-2"><a class="text-light" href="{{ route('blog') }}">
                        @if( session('sess_lang_name') == "English" ) Sandah News @else اخبار سندة @endif
                    </a></li>
                    <li class="w-100 mb-2"><a class="text-light" href="{{ route('about') }}">
                        @if( session('sess_lang_name') == "English" ) About Sandah @else عن سندة @endif
                    </a></li>
                    <li class="w-100 mb-2"><a class="text-light" href="{{ route('job') }}">
                        @if( session('sess_lang_name') == "English" ) Sandah Careers @else وظائف سندة @endif
                    </a></li>
                    <li class="w-100 mb-2"><a class="text-light" href="/faq">
                        @if( session('sess_lang_name') == "English" ) FAQs @else الأسئلة الشائعة @endif
                    </a></li>
                </ul>


            </div>
            <div class="col-lg-3">
                <h5 class="text-light">
                    <i class="fa-solid fa-map-location-dot"></i>
                    @if( session('sess_lang_name') == "English" ) Our Branches @else فروعنا @endif
                </h5>

                <ul class="p-0">
                    @php
                        $service = \App\Models\Testimonial::where('rating', 1)->orderBy('name', 'asc')->first();
                        $branchesCount = \App\Models\Testimonial::where('rating', null)->orWhere('rating', 0)->count();
                    @endphp
                    <li>
                        <a class="text-light" href="/branches">
                            <span class="fw-bold">
                                @if( session('sess_lang_name') == "English" ) Main Branche: @else الفرع الرئيسي:  @endif
                            </span>
                            <span>
                                @if( session('sess_lang_name') == "English" ) 21 B, Bin Laden Tower - Gamet El-Dowal El-Arabia Street - Mohandessin @else 21 ب برج بن لادن - جامعه الدول العربيه - المهندسين @endif
                            </span>
                        </a>
                    </li>
                    <li>
                        <a class="text-light" href="/branches">
                            <span class="fw-bold">
                                @if( session('sess_lang_name') == "English" ) Other Sandah Branches: @else فروع سندة أخرى: @endif
                             </span>
                            46
                            <span>
                                @if( session('sess_lang_name') == "English" ) branches @else فروع @endif
                            </span>
                        </a>
                    </li>
                </ul>
                
                <h5 class="text-light">
                    
                     @if( session('sess_lang_name') == "English" ) Our Policy @else سياستنا @endif    
                </h5>

                <ul class="p-0">
                    <li>
                        <a class="text-light" href="https://sandah.org/privacy-policy">
                            <span class="fw-bold">
                                @if( session('sess_lang_name') == "English" ) Privacy Policy @else سياسة الخصوصية @endif    
                            </span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

                
                



        <div class="row">
            <div class="row align-items-center pt-4 mt-3 border-top border-secondary">
                <div class="col-lg-12">
                    <div class="d-flex align-items-center gap-2 text-white footer-accerdits-title">
                        <span class="text">
                            
                            @if( session('sess_lang_name') == "English" ) 
                                For complaints and suggestions, please contact the hotline at <a style="color: #fff;" href="tel:15143">15143</a> or on WhatsApp at <a style="color: #fff;" href="https://wa.me/+201111441437">01111441437</a>.
                            @else 
                                للشكاوي و المقترحات برجاء التواصل على الخط الساخن<a  style="color: #fff;" href="tel:15143"> 15143  </a> او على رقم الواتساب  <a  style="color: #fff;" href="https://wa.me/+201111441437"> 01111441437 </a>
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>


        <div class="row">
            <div class="row align-items-center pt-4 mt-3 border-top border-secondary">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center gap-2 text-white footer-accerdits-title">
                        <span class="text">
                            @if( session('sess_lang_name') == "English" ) License No. 5 for the Financial Regulatory Authority @else ترخيص رقم 5 لهيئة الرقابة المالية  @endif
                        </span>
                        <span class="seperator"> | </span>
                        <span class="text">
                             @if( session('sess_lang_name') == "English" ) Contact Us: 15143 @else تواصل معنا 15143  @endif
                         </span>
                    </div>
                </div>
                <div class="col-lg-6">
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
    </div>
</div>
