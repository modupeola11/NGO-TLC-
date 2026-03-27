@include('admin/partials/header')


<div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">TKP Dashboard</li>
                        </ol>


                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Campus Evangelism and Mission Secretaries Summit (CEMSS)
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                    <tr>
                                        <th>Contact Address</th>
                                        <th>School</th>
                                        <th>Department</th>
                                        <th>Level</th>
                                        <th>Fellowship</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tfoot>
                                    <tr>
                                        <th>Contact Address</th>
                                        <th>School</th>
                                        <th>Department</th>
                                        <th>Level</th>
                                        <th>Fellowship</th>
                                        <th>Action</th>
                                    </tr>
                                    </tfoot>
                                    <tbody>
                                        @foreach($campus as $campuss)
                                        <tr>
                                            <td>{{$campuss->contact_address}}</td>
                                            <td>{{$campuss->school}}</td>
                                            <td>{{$campuss->department}}</td>
                                            <td>{{$campuss->level}}</td>
                                            <td>{{$campuss->fellowship}}</td>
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