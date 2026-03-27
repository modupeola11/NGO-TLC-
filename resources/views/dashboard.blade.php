@include('admin/partials/header')
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <ol class="breadcrumb mb-4">
                            <div class="alert alert-info" style="width: 100%">
                                <li class="breadcrumb-item active">TKP Dashboard</li>
                            </div>
                        </ol>
                        <div class="row">
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-primary text-white mb-4">
                                    <div class="card-body" style="font-weight: 600; font-size: 20px">Total Programs: {{$program}}</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="#">Create</a>
                                        <div class="small text-white"><a class="small text-white stretched-link" href="#">View</a></div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-success text-white mb-4">
                                    <div class="card-body" style="font-weight: 600">Total participants: {{$participant}}</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="#">View</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-danger text-white mb-4">
                                    <div class="card-body" style="font-weight: 600">Join Us Entries: {{$join_us}}</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="#">View</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-dark text-white mb-4">
                                    <div class="card-body" style="font-weight: 600">TLC Centers: {{$tlc_center}}</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="#">Create</a>
                                        <a class="small text-white stretched-link" href="#">View</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Recent Participants
                            </div>
                            <div class="card-body">
                            <table id="datatablesSimple">
                                    <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Name</th>
                                        <th>Telephone</th>
                                        <th>Email</th>
                                        <th>Gender</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tfoot>
                                    <tr>
                                        <th>Title</th>
                                        <th>Name</th>
                                        <th>Telephone</th>
                                        <th>Email</th>
                                        <th>Gender</th>
                                        <th>Action</th>
                                    </tr>
                                    </tfoot>
                                    <tbody>
                                        @foreach($people as $peoples)
                                        <tr>
                                            <td>{{$peoples->title}}</td>
                                            <td>{{$peoples->name}}</td>
                                            <td>{{$peoples->telephone}}</td>
                                            <td>{{$peoples->email}}</td>
                                            <td>{{$peoples->gender}}</td>
                                            <td><button type="submit" class="btn btn=link btn-sm">Update</button></td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </main>
@include('admin/partials/footer')