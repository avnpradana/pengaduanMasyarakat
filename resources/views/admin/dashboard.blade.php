@extends('layout')

@section('konten')
<div class="content">
    <div class="row">
        <!-- Total Reports -->
        <div class="col-xl-3 col-sm-6 col-12 d-flex">
            <div class="dash-widget w-100">
                <div class="dash-widgetimg">
                    <i data-feather="file-text" class="icon-lg"></i>
                </div>
                <div class="dash-widgetcontent">
                    <h5>{{ $totalReports }}</h5>
                    <h6>Total Reports</h6>
                </div>
            </div>
        </div>

        <!-- Menunggu -->
        <div class="col-xl-3 col-sm-6 col-12 d-flex">
            <div class="dash-widget dash1 w-100">
                <div class="dash-widgetimg">
                    <i data-feather="clock" class="icon-lg"></i>
                </div>
                <div class="dash-widgetcontent">
                    <h5>{{ $waitingReports }}</h5>
                    <h6>Menunggu</h6>
                </div>
            </div>
        </div>

        <!-- Diproses -->
        <div class="col-xl-3 col-sm-6 col-12 d-flex">
            <div class="dash-widget dash2 w-100">
                <div class="dash-widgetimg">
                    <i data-feather="loader" class="icon-lg"></i>
                </div>
                <div class="dash-widgetcontent">
                    <h5>{{ $processingReports }}</h5>
                    <h6>Diproses</h6>
                </div>
            </div>
        </div>

        <!-- Selesai -->
        <div class="col-xl-3 col-sm-6 col-12 d-flex">
            <div class="dash-widget dash3 w-100">
                <div class="dash-widgetimg">
                    <i data-feather="check-circle" class="icon-lg"></i>
                </div>
                <div class="dash-widgetcontent">
                    <h5>{{ $completedReports }}</h5>
                    <h6>Selesai</h6>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Reports Table -->
    <div class="row mt-4">
        <div class="col-12 d-flex">
            <div class="card flex-fill w-100">
                <div class="card-header">
                    <h4 class="card-title mb-0">Recent Reports</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive dataview">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>User</th>
                                    <th>Kategori</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reports as $index => $report)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $report->user->name }}</td>
                                    <td>{{ $report->category->name ?? '-' }}</td>
                                    <td>{{ $report->title }}</td>
                                    <td>{{ Str::limit($report->description, 50) }}</td>
                                    <td>
                                        @if($report->status == 'menunggu')
                                            <span class="badge badge-warning">Menunggu</span>
                                        @elseif($report->status == 'diproses')
                                            <span class="badge badge-primary">Diproses</span>
                                        @else
                                            <span class="badge badge-success">Selesai</span>
                                        @endif
                                    </td>
                                    <td>{{ $report->created_at->format('d M Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
