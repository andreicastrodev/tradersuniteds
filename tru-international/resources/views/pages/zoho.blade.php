@extends('header.subpage')


@section('content')

<script type="text/javascript" id="zsiqchat">var $zoho=$zoho || {};$zoho.salesiq = $zoho.salesiq || {widgetcode: "siq9c7e05002582916d0315dfecfbc4747bc402bc79a7b1029a0224953bc53a4cb1", values:{},ready:function(){}};var d=document;s=d.createElement("script");s.type="text/javascript";s.id="zsiqscript";s.defer=true;s.src="https://salesiq.zohopublic.com/widget";t=d.getElementsByTagName("script")[0];t.parentNode.insertBefore(s,t);</script>

@endsection



@foreach($educationModules as $module)
<div class="accordion-item">
    <h2 class="accordion-header">
        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse-{{$module->id}}" aria-expanded="true" aria-controls="flush-collapse-{{$module->id}}">
            <div class="accordion-text">
                <div class="Module-item-title">Module: {{$module->name_module}}</div>
                <div class="Module-item-description d-flex" id="module-description-393216">3 Lesson | 21 Minutes | Beginner</div>
            </div>
        </button>
    </h2>
    <div id="flush-collapse-393216" class="accordion-collapse collapse" data-bs-parent="#accordion-393216" style="">
        <div class="accordion-body">
            <div class="d-flex lesson-div">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 32 32" fill="none" class="my-auto">
                    <circle opacity="0.2" cx="16" cy="16" r="16" transform="rotate(90 16 16)"></circle>
                    <path d="M12.7595 25.0455C12.2654 25.4698 11.515 25.4202 11.083 24.9353C10.6514 24.45 10.7019 23.713 11.1957 23.2887L19.6767 16.0008L11.1952 8.71254C10.701 8.28829 10.651 7.5513 11.0825 7.06639C11.5145 6.58104 12.2649 6.53148 12.7591 6.95573L22.262 15.1224C22.5199 15.3437 22.6679 15.6642 22.6679 16.0008C22.6679 16.3375 22.5199 16.6575 22.262 16.8793L12.7595 25.0455Z"></path>
                </svg>
                <div class="Lesson-title" onclick="GoToLesson('what-is-a-japanese-candlestick')">Lesson: What Is A Japanese Candlesticks?</div>
                <div class="Lesson-time ms-auto">6 Minutes</div>
            </div>
            <div class="d-flex lesson-div">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 32 32" fill="none" class="my-auto">
                    <circle opacity="0.2" cx="16" cy="16" r="16" transform="rotate(90 16 16)"></circle>
                    <path d="M12.7595 25.0455C12.2654 25.4698 11.515 25.4202 11.083 24.9353C10.6514 24.45 10.7019 23.713 11.1957 23.2887L19.6767 16.0008L11.1952 8.71254C10.701 8.28829 10.651 7.5513 11.0825 7.06639C11.5145 6.58104 12.2649 6.53148 12.7591 6.95573L22.262 15.1224C22.5199 15.3437 22.6679 15.6642 22.6679 16.0008C22.6679 16.3375 22.5199 16.6575 22.262 16.8793L12.7595 25.0455Z"></path>
                </svg>
                <div class="Lesson-title" onclick="GoToLesson('null')">Lesson: Test: What Is a Japanese Candlestick?</div>
                <div class="Lesson-time ms-auto">5 Minutes</div>
            </div><div class="d-flex lesson-div">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 32 32" fill="none" class="my-auto">
                    <circle opacity="0.2" cx="16" cy="16" r="16" transform="rotate(90 16 16)"></circle>
                    <path d="M12.7595 25.0455C12.2654 25.4698 11.515 25.4202 11.083 24.9353C10.6514 24.45 10.7019 23.713 11.1957 23.2887L19.6767 16.0008L11.1952 8.71254C10.701 8.28829 10.651 7.5513 11.0825 7.06639C11.5145 6.58104 12.2649 6.53148 12.7591 6.95573L22.262 15.1224C22.5199 15.3437 22.6679 15.6642 22.6679 16.0008C22.6679 16.3375 22.5199 16.6575 22.262 16.8793L12.7595 25.0455Z"></path>
                </svg>
                <div class="Lesson-title" onclick="GoToLesson('test-slug-1')">Lesson: Test Add Content</div>
                <div class="Lesson-time ms-auto">10 Minutes</div>
            </div>
            <div class="lesson-ads mx-auto"></div>
        </div>
    </div>

</div>
@endforeach