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
                                        <a href="{{ route('dashboard.export') }}" class="btn btn-success mb-3">Export to Excel</a>
                                        <table id="emailsTable" class="table table-bordered table-striped w-100">
                                            <thead>
                                                <tr>
                                                    <th>Email</th>
                                                    <th>IP Address</th>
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
                ajax: "{{ route('dashboard.data') }}",
                columns: [
                    { data: 'email', name: 'email' },
                    { data: 'ip_address', name: 'ip_address' }
                ]
            });
        });
    </script>
@endsection