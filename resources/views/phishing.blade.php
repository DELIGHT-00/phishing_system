@php
    session_start();
    $layout = 'layouts.layout';
  
@endphp

@extends($layout)

@section('title', 'Dashboard')

@section('content_page')
    <style>
        .iframe-wrapper {
            position: relative;
            width: 100%;
            height: 750px;
            overflow: hidden;
            border-bottom-left-radius: .25rem;
            border-bottom-right-radius: .25rem;
        }

        .iframe-wrapper iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }
    </style>

    <main class="app-main" id="main" tabindex="-1">

                        <div class="app-content-header">

                            <div class="container-fluid">

                                <div class="row">
                                    <div class="col-12">

                                        <div class="card rounded overflow-hidden mb-0">
                                            <div class="card-body p-0">
                                                <div class="iframe-wrapper">
                                                    {{-- iframe of catch_mev3 folder --}}
                                                    <iframe src="http://192.168.3.189:8000/" frameborder="0" class="w-100 d-block"></iframe>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>

                        </div>

                    

                    </main>
@endsection

@section('js_content')
    <script>
        $(document).ready(function() {
            
        });
    </script>
@endsection