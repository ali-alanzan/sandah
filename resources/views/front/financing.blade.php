@extends('front.layouts.master')

@section('seo_title', __('Financing'))
{{-- @section('seo_meta_description', $portfolio->seo_meta_description) --}}

@section('content')
    <div class="container py-5">
        <form method="POST" action="{{ route('financing.request') }}" class="row">
            @csrf

            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif


            <div class="col-lg-12">
                <div class="bg-image rounded-4 p-5 mb-5" style="background-image: url('{{ asset('uploads/finance-sanda-banner.jpeg') }}')">
                    <div class="w-80 mb-5" style="visibility:hidden">
                        <h3 class="fw-bold text-white">{{ translateField($other_page_items->page_services_title) }}</h3>
                        <p class="text-light mb-5 pb-5">{{ translateField($other_page_items->page_services_seo_title) }}</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-10 mx-auto">
                <div class="bg-white rounded-4 shadow py-4 px-3 mb-4" style="margin-top: -85px">
                    <h5 class="mb-3 fw-bold">{{ translateField($other_page_items->page_services_seo_meta_description) }}</h5>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="fw-bold mb-2 small" for="">
                                    @if( session('sess_lang_name') == "English" ) Full Name  @else الاسم الرباعي   @endif
                                </label>
                                <input name="name" class="form-control border border-light rounded-4" type="text"
                                    placeholder="@if( session('sess_lang_name') == "English" ) Full Name @else الاسم الرباعي @endif"  required />
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="fw-bold mb-2 small" for="">
                                    @if( session('sess_lang_name') == "English" ) Mobile Number @else رقم الموبيل @endif
                                </label>
                                <input name="phone" class="form-control border border-light rounded-4 @if( session('sess_lang_name') == "English" ) @else text-right @endif" type="text"
                                    placeholder="+0123456789" required />
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label name="over_12" class="fw-bold mb-2 small" for="">
                                    @if( session('sess_lang_name') == "English" ) Is your age over 21? @else هل سنك أكبر من 21 سنة؟ @endif
                                </label>
                                <select name="" class="form-select border border-light rounded-4" name="">
                                    <option value="">
                                        @if( session('sess_lang_name') == "English" ) Select the answer. @else اختر الاجابه @endif
                                    </option>
                                    <option value="1">
                                        @if( session('sess_lang_name') == "English" ) Yes @else نعم @endif
                                    </option>
                                    <option value="0">
                                        @if( session('sess_lang_name') == "English" ) No @else لا @endif
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="fw-bold mb-2 small" for="">
                                    @if( session('sess_lang_name') == "English" ) National ID Number @else رقم بطاقة الرقم القومي @endif    
                                </label>
                                <input name="ID_number" class="form-control border border-light rounded-4 @if( session('sess_lang_name') == "English" ) @else text-right @endif" type="number"
                                    placeholder="2345679879451" required />
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="fw-bold mb-2 small" for="">
                                    @if( session('sess_lang_name') == "English" ) Financing Amount @else مبلغ التمويل @endif    
                                </label>
                                <input name="price" class="form-control border border-light rounded-4 @if( session('sess_lang_name') == "English" ) @else text-right @endif" type="number"
                                    placeholder="@if( session('sess_lang_name') == "English" ) Financing Amount @else مبلغ التمويل @endif "  required/> 
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="fw-bold mb-2 small" for="">
                                    @if( session('sess_lang_name') == "English" ) Governorate where the project is located @else المحافظة التي يوجد بها المشروع @endif
                                </label>
                                <select class="form-select border border-light rounded-4" name="city">
                                    <option value="">
                                        @if( session('sess_lang_name') == "English" ) Select the Governorate @else اختر المحافظة  @endif
                                    </option>
                                    @if( session('sess_lang_name') == "English" )
                                        <option value="cairo">Cairo</option>
                                        <option value="giza">Giza</option>
                                        <option value="alexandria">Alexandria</option>
                                        <option value="port_said">Port Said</option>
                                        <option value="suez">Suez</option>
                                        <option value="dakahlia">Dakahlia</option>
                                        <option value="sharqia">Sharqia</option>
                                        <option value="qalyubia">Qalyubia</option>
                                        <option value="kafr_el_sheikh">Kafr El Sheikh</option>
                                        <option value="beheira">Beheira</option>
                                        <option value="monufia">Monufia</option>
                                        <option value="gharbia">Gharbia</option>
                                        <option value="fayoum">Fayoum</option>
                                        <option value="beni_suef">Beni Suef</option>
                                        <option value="minya">Minya</option>
                                        <option value="asyut">Asyut</option>
                                        <option value="sohag">Sohag</option>
                                        <option value="qena">Qena</option>
                                        <option value="luxor">Luxor</option>
                                        <option value="aswan">Aswan</option>
                                        <option value="red_sea">Red Sea</option>
                                        <option value="new_valley">New Valley</option>
                                        <option value="matrouh">Matrouh</option>
                                        <option value="north_sinai">North Sinai</option>
                                        <option value="south_sinai">South Sinai</option>
                                    @else
                                        <option value="cairo">القاهرة</option>
                                        <option value="giza">الجيزة</option>
                                        <option value="alexandria">الإسكندرية</option>
                                        <option value="port_said">بورسعيد</option>
                                        <option value="suez">السويس</option>
                                        <option value="dakahlia">الدقهلية</option>
                                        <option value="sharqia">الشرقية</option>
                                        <option value="qalyubia">القليوبية</option>
                                        <option value="kafr_el_sheikh">كفر الشيخ</option>
                                        <option value="beheira">البحيرة</option>
                                        <option value="monufia">المنوفية</option>
                                        <option value="gharbia">الغربية</option>
                                        <option value="fayoum">الفيوم</option>
                                        <option value="beni_suef">بني سويف</option>
                                        <option value="minya">المنيا</option>
                                        <option value="asyut">أسيوط</option>
                                        <option value="sohag">سوهاج</option>
                                        <option value="qena">قنا</option>
                                        <option value="luxor">الأقصر</option>
                                        <option value="aswan">أسوان</option>
                                        <option value="red_sea">البحر الأحمر</option>
                                        <option value="new_valley">الوادي الجديد</option>
                                        <option value="matrouh">مطروح</option>
                                        <option value="north_sinai">شمال سيناء</option>
                                        <option value="south_sinai">جنوب سيناء</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="fw-bold mb-2 small" for="">
                                    @if( session('sess_lang_name') == "English" ) Do you have an existing project that has been running for 6 months or more? @else هل لديك مشروع قائم لمدة 6 شهور أو اكثر؟   @endif
                                </label>
                                <select name="project_months" class="form-select border border-light rounded-4" required>
                                    <option value="">@if( session('sess_lang_name') == "English" ) Select the answer. @else اختر الاجابه @endif </option>
                                    <option value="1">
                                        @if( session('sess_lang_name') == "English" ) Yes @else نعم @endif
                                    </option>
                                    <option value="0">
                                        @if( session('sess_lang_name') == "English" ) No @else لا @endif
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="fw-bold mb-2 small" for="">
                                    @if( session('sess_lang_name') == "English" ) Business Type @else نوع النشاط @endif
                                </label>
                                <select class="form-select border border-light rounded-4" name="type_activity">
                                    <option value="">
                                        @if( session('sess_lang_name') == "English" ) Business Type  @else نوع النشاط @endif
                                    </option>
                                    @if( session('sess_lang_name') == "English" )
                                        <option value="service">Service</option>
                                        <option value="commercial">Commercial</option>
                                        <option value="industrial">Industrial</option>
                                        <option value="agricultural">Agricultural</option>
                                        <option value="productive">Productive</option>
                                        <option value="craft">Craft</option> 
                                    @else 
                                        <option value="خدمي">خدمي</option>
                                        <option value="تجاري">تجاري</option>
                                        <option value="صناعي">صناعي</option>
                                        <option value="زراعي">زراعي</option>
                                        <option value="انتاجي">انتاجي</option>
                                        <option value="حرفي">حرفي</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="d-grid">
                            <button class="btn btn-primary rounded-4" type="submit">
                                @if( session('sess_lang_name') == "English" ) Send @else ارسال @endif    
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </form>
    </div>
@endsection
