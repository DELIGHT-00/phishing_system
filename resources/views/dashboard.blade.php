@php
    session_start();
    $layout = 'layouts.layout';
  
@endphp

@extends($layout)

@section('title', 'Dashboard')

@section('content_page')
    <main class="app-main" id="main" tabindex="-1">

                        <div class="app-content-header">

                            <div class="container-fluid">

                                <div class="row">
                                    <div class="col-12">

                                      
                                    </div>
                                </div>

                            </div>

                        </div>

                        <div class="app-content">
                            <div class="container-fluid">
                                <div class="card">
                                    <div class="card-body">
                                        <table id="emailsTable" class="table table-bordered table-striped w-100">
                                            <thead>
                                                <tr>
                                                    <th>Export</th>
                                                    <th>Scenario</th>
                                                    <th>Email Notification Date & Time</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </main>
@endsection

@section('js_content')
    <script>
        $(document).ready(function() {
            $('#emailsTable').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                orderable: true,
                "ajax": {
                    "url": "{{ route('dashboard.data') }}",
                    "type": "GET",
                },
                order: [[2, 'desc']],
                columns: [
                    { 
                        data: 'excel', 
                        name: 'excel',
                        class: 'text-center'
                    },
                    { 
                        data: 'scenario', 
                        name: 'scenario',
                    },
                    { 
                        data: 'created_at', 
                        name: 'created_at',
                    }
                ]
            });
        });
    </script>
@endsection