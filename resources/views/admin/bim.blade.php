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
                                Bankers in Mission
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                    <tr>
                                        <th>Participant ID</th>
                                        <th>Contact Address</th>
                                        <th>Bank Address</th>
                                        <th>Postal Address</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tfoot>
                                    <tr>
                                        <th>Participant ID</th>
                                        <th>Contact Address</th>
                                        <th>Bank Address</th>
                                        <th>Postal Address</th>
                                        <th>Action</th>
                                    </tr>
                                    </tfoot>
                                    <tbody>
                                        @foreach($banker as $bankers)
                                        <tr>
                                            <td>{{$bankers->participant_id}}</td>
                                            <td>{{$bankers->contact_address}}</td>
                                            <td>{{$bankers->bank_address}}</td>
                                            <td>{{$bankers->postal_address}}</td>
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