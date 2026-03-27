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
                                Students in Mission
                        </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                    <tr>
                                            <th>Contact Address</th>
                                            <th>School</th>
                                            <th>Postal Address</th>
                                            <th>Fellowship</th>
                                            <th>Department</th>
                                            <th>Action</th>
                                        </tr>

                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>Contact Address</th>
                                            <th>School</th>
                                            <th>Postal Address</th>
                                            <th>Fellowship</th>
                                            <th>Department</th>
                                            <th>Action</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        @foreach($student as $students)
                                        <tr>
                                            <td>{{$students->contact_address}}</td>
                                            <td>{{$students->school}}</td>
                                            <td>{{$students->postal_address}}</td>
                                            <td>{{$students->fellowship}}</td>
                                            <td>{{$students->department}}</td>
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