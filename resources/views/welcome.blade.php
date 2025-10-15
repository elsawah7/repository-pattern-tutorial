<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Repository Pattern Example</title>

    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap JS -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>

    <!-- Custom CSS (inline structure) -->
    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 40px;
        }

        .section-title {
            text-align: center;
            color: #343a40;
            margin-bottom: 20px;
        }

        .nav-tabs .nav-link.active {
            background-color: #007bff;
            color: #fff;
        }

        .tab-content {
            background: #fff;
            padding: 20px;
            border: 1px solid #dee2e6;
            border-top: none;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.04);
        }
    </style>
</head>

<body>
    <section id="tabs">
        <div class="container">
            <h6 class="section-title h1">Repository Pattern Example</h6>

            <div class="row">
                <div class="col-md-12">

                    <!-- Nav Tabs -->
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="store-tab" data-toggle="tab" href="#store" role="tab"
                                aria-controls="store" aria-selected="true">Store Data</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="read-tab" data-toggle="tab" href="#read" role="tab"
                                aria-controls="read" aria-selected="false">Read Data</a>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content" id="myTabContent">

                        <!-- Store Data (structure only) -->
                        <div class="tab-pane fade show active" id="store" role="tabpanel"
                            aria-labelledby="store-tab">
                            @if (@session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif
                            <form method="POST" action="{{ route('users.store') }}">
                                @csrf
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="inputName">Name</label>
                                        <input type="text" class="form-control" id="inputName"
                                            placeholder="Enter name" name="name">
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="inputEmail">Email</label>
                                        <input type="email" class="form-control" id="inputEmail"
                                            placeholder="Enter email" name="email">
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="inputPassword">Password</label>
                                        <input type="password" class="form-control" id="inputPassword"
                                            placeholder="Enter password" name="password">

                                    </div>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="reset" class="btn btn-secondary mr-2">Reset</button>
                                    <input type="submit" class="btn btn-primary"></input>
                                </div>
                            </form>
                        </div>

                        <!-- Read Data (structure only - empty table body) -->
                        <div class="tab-pane fade" id="read" role="tabpanel" aria-labelledby="read-tab">
                            <h5 class="mb-3">Stored Data</h5>

                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="thead-light">
                                        <tr>
                                            <th style="width:8%">#</th>
                                            <th style="width:32%">Name</th>
                                            <th style="width:35%">Email</th>
                                            <th style="width:25%">Created At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($users as $user)
                                            <tr>
                                                <td>{{ $user->id }}</td>
                                                <td>{{ $user->name }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td>{{ $user->created_at->diffForHumans() }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- pagination / controls structure -->
                            <nav aria-label="Page navigation example">
                                <ul class="pagination justify-content-end mb-0">
                                    <li class="page-item disabled"><a class="page-link" href="#"
                                            tabindex="-1">Previous</a></li>
                                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item"><a class="page-link" href="#">Next</a></li>
                                </ul>
                            </nav>
                        </div>

                    </div> <!-- /.tab-content -->

                </div> <!-- /.col -->
            </div> <!-- /.row -->
        </div> <!-- /.container -->
    </section>

    <!-- Initialize Bootstrap tabs (optional) -->
    <script>
        $(function() {
            $('#myTab a').on('click', function(e) {
                e.preventDefault();
                $(this).tab('show');
            });
        });
    </script>
</body>

</html>
