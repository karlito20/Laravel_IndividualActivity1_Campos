<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/style.css">
    <title>Home</title>
</head>

<body>
    <div class="container section">
        <div class="container">
            <h1>Candidate Details</h1>
        </div>
        <form action="/add" class="form d-flex flex-column gap-3" method="POST">
            @csrf
            <div class="container">
                <input type="text" name="first_name" placeholder="First Name*" required>
                <input type="text" name="middle_name" placeholder="Middle Name" required>
                <input type="text" name="last_name" placeholder="Last Name*" required>
                <select name="gender" required>
                    <option value="">Gender*</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>
            <div class="container">
                <textarea name="address" placeholder="Address*" required></textarea>
            </div>
            <div class="container">
                <select name="position" required>
                    <option value="">Position*</option>
                    <option value="President">President</option>
                    <option value="Vice President">Vice President</option>
                    <option value="Secretary">Secretary</option>
                    <option value="Treasurer">Treasurer</option>
                    <option value="Officer">Officer</option>
                </select>
                <input type="text" name="party" placeholder="Party*" required>
            </div>
            <div class="container"><button type="submit" class="btn btn-dark">Confirm</button></div>
        </form>
    </div>
    <div class="container section">
        <div class="container">
            <h1>Candidates</h1>
        </div>
        <form action="/" method="GET">
            <div class="container">
                <input type="text" name="search" placeholder="Search Party..." value="{{ request('search') }}"
                    required>
                <button type="submit" class="btn btn-light">Search</button>
                <a href="/" class="btn btn-tertiary text-danger">Clear</a>
            </div>
        </form>
        <div class="container">
            <table class="table w-100 mt-2 table-bordered table-striped">
                <tr>
                    <th>First Name</th>
                    <th>Middle Name</th>
                    <th>Last Name</th>
                    <th>Gender</th>
                    <th>Address</th>
                    <th>Position</th>
                    <th>Party</th>
                    <th>Action</th>
                </tr>
                @foreach ($candidates as $candidate)
                    <tr>
                        <td>{{ $candidate->first_name }}</td>
                        <td>{{ $candidate->middle_name }}</td>
                        <td>{{ $candidate->last_name }}</td>
                        <td>{{ $candidate->gender }}</td>
                        <td>{{ $candidate->address }}</td>
                        <td>{{ $candidate->position }}</td>
                        <td>{{ $candidate->party }}</td>
                        <td>
                            <a href="/edit/{{ $candidate->id }}" class="btn btn-dark">Edit</a>
                            <a href="/delete/{{ $candidate->id }}" class="btn btn-danger">Delete</a>
                        </td>
                    </tr>
                @endforeach
            </table>
            <div class="container">{{ $candidates->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
    <script src="/js/bootstrap.bundle.min.js"></script>
</body>

</html>
