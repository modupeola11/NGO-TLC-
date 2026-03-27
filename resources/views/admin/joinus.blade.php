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
                                Join Us
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Address</th>
                                        <th>Telephone</th>
                                        <th>email</th>
                                        <th>Profession</th>
                                        <th>Church Affilation</th>
                                        <th>Nationality</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tfoot>
                                    <tr>
                                        <th>Name</th>
                                        <th>Address</th>
                                        <th>Telephone</th>
                                        <th>email</th>
                                        <th>Profession</th>
                                        <th>Church Affilation</th>
                                        <th>Nationality</th>
                                        <th>Action</th>
                                    </tr>
                                    </tfoot>
                                    <tbody>
                                        @foreach($joinus as $joinuss)
                                        <tr>
                                            <td>{{$joinuss->name}}</td>
                                            <td>{{$joinuss->address}}</td>
                                            <td>{{$joinuss->telephone}}</td>
                                            <td>{{$joinuss->email}}</td>
                                            <td>{{$joinuss->profession}}</td>
                                            <td>{{$joinuss->church_affiliation}}</td>
                                            <td>{{$joinuss->nationality}}</td>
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