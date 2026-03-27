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
                                Missionary Exposure and Experience
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                    <tr>
                                        <th>Marital Status</th>
                                        <th>Profession</th>
                                        <th>Occupation</th>
                                        <th>Language You Speak</th>
                                        <th>Action</th>
                                    </tr>

                                    </thead>
                                    <tfoot>
                                    <tr>
                                        <th>Marital Status</th>
                                        <th>Profession</th>
                                        <th>Occupation</th>
                                        <th>Language You Speak</th>
                                        <th>Action</th>
                                    </tr>
                                    </tfoot>
                                    <tbody>
                                        @foreach($mee as $mees)
                                        <tr>
                                            <td>{{$mees->marital_status}}</td>
                                            <td>{{$mees->profession}}</td>
                                            <td>{{$mees->occupation}}</td>
                                            <td>{{$mees->language_you_speak}}</td>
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