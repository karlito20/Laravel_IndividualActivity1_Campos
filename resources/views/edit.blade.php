<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/style.css">
    <title>Edit Candidate</title>
</head>

<body>
    <div class="container section">
        <div class="container">
            <h1>Candidate Details</h1>
        </div>
        <form action="/update/{{ $candidate->id }}" class="form d-flex flex-column gap-3" method="POST">
            @csrf
            <div class="container">
                <input type="text" name="first_name" placeholder="First Name*" value="{{ $candidate->first_name }}"
                    required>
                <input type="text" name="middle_name" placeholder="Middle Name" value="{{ $candidate->middle_name }}"
                    required>
                <input type="text" name="last_name" placeholder="Last Name*" value="{{ $candidate->last_name }}"
                    required>
                <select name="gender" required>
                    <option value="">Gender*</option>
                    <option value="Male" {{ $candidate->gender == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ $candidate->gender == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
            </div>
            <div class="container">
                <textarea name="address" placeholder="Address*" required>{{ $candidate->address }}</textarea>
            </div>
            <div class="container">
                <select name="position" required>
                    <option value="">Position*</option>
                    <option value="President" {{ $candidate->position == 'President' ? 'selected' : '' }}>President
                    </option>
                    <option value="Vice President" {{ $candidate->position == 'Vice President' ? 'selected' : '' }}>Vice
                        President</option>
                    <option value="Secretary" {{ $candidate->position == 'Secretary' ? 'selected' : '' }}>Secretary
                    </option>
                    <option value="Treasurer" {{ $candidate->position == 'Treasurer' ? 'selected' : '' }}>Treasurer
                    </option>
                    <option value="Officer" {{ $candidate->position == 'Officer' ? 'selected' : '' }}>Officer</option>
                </select>
            </div>
            <div class="container"><input type="text" name="party" placeholder="Party*"
                    value="{{ $candidate->party }}" required></div>
            <div class="container">
                <button type="submit" class="btn btn-dark">Confirm</button>
                <a href="/" class="btn btn-tertiary text-danger">Cancel</a>
            </div>
        </form>
    </div>
    <script src="/js/bootstrap.bundle.min.js"></script>
</body>

</html>
