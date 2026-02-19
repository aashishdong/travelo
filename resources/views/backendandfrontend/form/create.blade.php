<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Document Submission Form</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Submission Form</h4>
                    </div>

                    <div class="card-body">
                        <form action="{{route('admin.store')}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <!-- Full Name -->
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" name="fullname"
                                    placeholder="Enter your full name" required>
                            </div>

                            <!-- Address -->
                            <div class="mb-3">
                                <label class="form-label" for="fullname">Address</label>
                                <textarea class="form-control" name="address" rows="3" placeholder="Enter your address" required></textarea>
                            </div>

                            <!-- Phone Number -->
                            <div class="mb-3">
                                <label class="form-label" for="number">Phone Number</label>
                                <input type="tel" class="form-control" name="number"
                                    placeholder="Enter your phone number" required>
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label class="form-label" for="email">Email</label>
                                <input type="email" class="form-control" name="email"
                                    placeholder="Enter your email address" required>
                            </div>

                            <!-- Help Type -->
                            <div>
                                <label for="help" class="block text-sm font-medium text-gray-700 mb-1">Type of Help
                                    Needed</label>
                                <select id="help" name="help" required
                                    class="w-full rounded-lg border-gray-300 bg-white focus:border-blue-500 focus:ring-blue-500 px-4 py-2">
                                    <option value="">-- Select Help Type --</option>
                                    <option value="food">Food</option>
                                    <option value="money">Money</option>
                                    <option value="treatment">Treatment</option>
                                    <option value="clothes">Clothes</option>
                                    <option value="shelter">Shelter</option>
                                </select>
                            </div>

                            {{-- <!-- Multiple Document Upload -->
                            <div class="mb-3">
                                <label class="form-label" for="documents">Upload Documents</label>
                                <input type="file" class="form-control" name="documents[]" multiple required>
                                <div class="form-text">You can upload multiple files (PDF, JPG, PNG).</div>
                            </div> --}}



                            <!-- Submit Button -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    Submit
                                </button>
                            </div>

                        </form>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
