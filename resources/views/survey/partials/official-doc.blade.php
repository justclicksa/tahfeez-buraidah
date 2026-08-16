{{-- قالب الاستمارة الرسمية: صورة الأصل + خانات البيانات المتراكبة (نِسَب مئوية) --}}
<div id="officialDoc" class="docsheet">
    <img class="doc-bg"
         src="{{ asset('assets/form/form-blank.png') }}"
         data-blank="{{ asset('assets/form/form-blank.png') }}"
         data-stamped="{{ asset('assets/form/form-stamped.png') }}"
         alt="نموذج الاستمارة الرسمي">

    <img id="docPhoto" class="ov-photo" alt="الصورة الشخصية" style="left:5.7%;top:4.4%;width:14%;height:12%;display:none">

    <div class="ov right"       data-doc="fullName"    style="top:23.8%;left:6%;width:87%;font-size:16px"></div>

    <div class="ov center"      data-doc="idNumber"    style="top:32.5%;left:64.5%;width:30%"></div>
    <div class="ov center mask" data-doc="idTypeShort" style="top:32.55%;left:35%;width:29%"></div>
    <div class="ov center"      data-doc="idExpiry"    style="top:32.5%;left:6%;width:28.5%"></div>

    <div class="ov center"      data-doc="nationality" style="top:36.5%;left:64.5%;width:30%"></div>
    <div class="ov center"      data-doc="gender"      style="top:36.5%;left:35%;width:29%"></div>
    <div class="ov center"      data-doc="birthInfo"   style="top:36.5%;left:6%;width:28.5%;font-size:13px"></div>

    <div class="ov center"      data-doc="qualification" style="top:44.4%;left:74%;width:21%"></div>
    <div class="ov center"      data-doc="major"         style="top:44.4%;left:56%;width:18%"></div>
    <div class="ov center"      data-doc="workplace"     style="top:44.4%;left:27%;width:29%"></div>
    <div class="ov center"      data-doc="jobTitle"      style="top:44.4%;left:6%;width:21%"></div>

    <div class="ov center"      data-doc="phone"  style="top:54.5%;left:73%;width:21%;font-size:13px"></div>
    <div class="ov center"      data-doc="mobile" style="top:54.5%;left:51%;width:22%;font-size:13px"></div>
    <div class="ov center"      data-doc="city"   style="top:54.5%;left:28.5%;width:22%;font-size:13px"></div>
    <div class="ov center"      data-doc="region" style="top:54.5%;left:6.5%;width:22%;font-size:13px"></div>

    <div class="ov center"      data-doc="district" style="top:58.5%;left:73%;width:21%;font-size:13px"></div>
    <div class="ov center"      data-doc="street"   style="top:58.5%;left:51%;width:22%;font-size:13px"></div>
    <div class="ov center mask" data-doc="buildingNo" style="top:58.5%;left:29%;width:20.5%;font-size:13px"></div>
    <div class="ov center mask" data-doc="aptNo"      style="top:58.5%;left:7%;width:20.5%;font-size:13px"></div>

    <div class="ov right"       data-doc="twitter"  style="top:64.4%;left:7%;width:55%"></div>
    <div class="ov right"       data-doc="facebook" style="top:66.4%;left:7%;width:55%"></div>
    <div class="ov right"       data-doc="email"    style="top:68.4%;left:7%;width:55%"></div>

    <img id="docSignature" class="ov-sig"   alt="التوقيع" style="left:13%;top:71.8%;width:33%;height:5.5%;display:none">
    <img id="docStampOv"   class="ov-stamp" alt="الختم"   style="left:30%;top:78%;width:24%;height:10%;display:none">
</div>
