@extends('frontend.layouts.main')
@section('main-container')
    <!-- ======= Appointment Section ======= -->
    <section id="appointment" class="appointment section-bg">
        <div class="container" data-aos="fade-up">

            <div class="section-title">
                <h2>Make an Appointment</h2>
                <p>Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint
                    consectetur velit. Quisquam quos quisquam cupiditate. Et nemo qui impedit suscipit alias ea. Quia fugiat
                    sit in iste officiis commodi quidem hic quas.</p>
            </div>


            <div class="alert alert-dismissible fade" role="alert" id="availabilityMessage">
                <span id="availabilityMessageText"></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>

            <form action="{{ url('/appointment/createAppointment') }}" method="post" role="form" class="php-email-form"
                data-aos="fade-up" data-aos-delay="100">
                @csrf
                <div class="row">
                    <div class="col-md-4 form-group">
                        <input type="text" name="name" class="form-control" id="name"
                            placeholder="Your Name"value="{{ $user->name }}" required>
                    </div>
                    <div class="col-md-4 form-group mt-3 mt-md-0">
                        <input type="email" class="form-control" name="email" id="email"
                            placeholder="Your Email"value="{{ $user->email }}" required>
                    </div>

                    <div class="col-md-4 form-group mt-3 mt-md-0">
                        <input type="tel" class="form-control" name="phone_no" id="phone" placeholder="Your Phone"
                            required max="20">
                    </div>
                    <div class="col-md-4 form-group mt-3 mt-md-0">
                        <input type="number" class="form-control" name="age" id="age" placeholder="Your Age"
                            required min="1" max="150" oninput="validateAge(this)">
                    </div>
                    <div class="col-md-4 form-group mt-3 mt-md-0">
                        <select class="form-control" name="gender" id="gender" required>
                            <option value="" disabled selected>Select your gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>


                </div>
                <div class="row">
                    <div class="col-md-4 form-group mt-3">
                        <input type="datetime-local" name="scheduled_date" class="form-control" id="date"
                            placeholder="Appointment Date" required min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                            max="{{ date('Y-m-d', strtotime('+4 days')) }}T23:59">
                    </div>

                    <div class="col-md-4 form-group mt-3">
                        <select name="department" id="department" class="form-select">
                            <option value="">Select Department</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}">{{ $department->depart_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 form-group mt-3">
                        <select name="doctor" id="doctor" class="form-select">
                            <option value="">Select Doctor</option>
                        </select>
                    </div>
                </div>
                <div class="text-center">
                    <button type="submit" id="bookButton">Submit</button>
                </div>
            </form>
        </div>
        {{-- validation --}}
        <script>
            // Get the datetime input field
            var dateField = document.getElementById('date');

            // Get the current date
            var currentDate = new Date();

            // Calculate the minimum and maximum dates
            var minDate = new Date(currentDate.getTime() + 86400000); // Tomorrow
            var maxDate = new Date(currentDate.getTime() + (86400000 * 4)); // Three days from tomorrow

            // Format dates as strings for the input field
            var minDateString = minDate.toISOString().slice(0, 16);
            var maxDateString = maxDate.toISOString().slice(0, 16);

            // Set the min and max attributes of the datetime input field++++
            dateField.setAttribute('min', minDateString);
            dateField.setAttribute('max', maxDateString);

            function validateAge(input) {
                let value = parseInt(input.value, 10);
                if (value < 1) input.value = '';
                if (value > 100) input.value = 100;
            }
            document.getElementById('phone').addEventListener('input', function(evt) {
                // Get the input value
                let inputValue = evt.target.value;

                // Remove non-numeric characters except '+'
                let numericValue = inputValue.replace(/[^0-9+]/g, '');

                // Update the input value
                evt.target.value = numericValue;
            });
        </script>
        {{-- check department --}}
        <script>
            document.getElementById('department').addEventListener('change', function() {
                const departmentId = this.value; // Get the selected department ID

                // Fetch doctors based on the selected department ID
                fetch(`{{ url('/api/doctorUpdate') }}/${departmentId}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        // Update the options of the doctor select element
                        const doctorSelect = document.getElementById('doctor');
                        doctorSelect.innerHTML = ''; // Clear existing options
                        // Add default "Select Doctor" option
                        const defaultOption = document.createElement('option');
                        defaultOption.value = '';
                        defaultOption.textContent = 'Select Doctor';
                        doctorSelect.appendChild(defaultOption);
                        // Add options for each doctor fetched
                        data.forEach(doctor => {
                            const option = document.createElement('option');
                            option.value = doctor.id;
                            option.textContent = doctor.name;
                            doctorSelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        // Handle errors
                        console.error('There was a problem with the fetch operation:', error);
                        // Clear the doctor select element
                        document.getElementById('doctor').innerHTML = '<option value="">Select Doctor</option>';
                    });
            });
        </script>
        {{-- Api for doctor avability --}}
        <script>
            function checkDoctorAvailability() {
                // Retrieve values of appointment time, department name, and doctor name
                const appointmentTime = document.querySelector('#date').value;
                const departmentName = document.querySelector('#department').value;
                const doctorId = document.getElementById('doctor').value;

                // Check if all fields have values
                if (appointmentTime && departmentName && doctorId) {
                    fetch("{{ route('api.check.appointment') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                    'content')
                            },
                            body: JSON.stringify({
                                appointmentTime: appointmentTime,
                                departmentName: departmentName,
                                doctorId: doctorId
                            })
                        })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Network response was not ok');
                            }
                            return response.json();
                        })
                        .then(data => {
                            // Process the response data
                            console.log(data);
                            // Update the message container and booking button based on the response
                            const availabilityMessage = document.getElementById('availabilityMessage');
                            const bookButton = document.getElementById('bookButton');
                            const availabilityMessageText = document.getElementById('availabilityMessageText');

                            if (data.message === 'Doctor is available.') {
                                // Display a success message to the user
                                availabilityMessageText.textContent = 'Doctor is available.';
                                availabilityMessage.classList.remove('alert-danger');
                                availabilityMessage.classList.add('alert-success');
                                // Enable the booking button
                                bookButton.disabled = false;
                            } else {
                                // Display a message indicating that the doctor is booked
                                availabilityMessageText.textContent = 'Doctor is booked at that time.';
                                availabilityMessage.classList.remove('alert-success');
                                availabilityMessage.classList.add('alert-danger');
                                // Disable the booking button
                                bookButton.disabled = true;
                            }

                            // Show or hide the alert container based on whether it has content
                            if (data.message || data.additionalMessage) {
                                // Show the alert container
                                availabilityMessage.classList.add('show');
                            } else {
                                // Hide the alert container
                                availabilityMessage.classList.remove('show');
                            }

                            if (data.additionalMessage) {
                                // Append the additional message to the alert container
                                availabilityMessage.innerHTML += `<br>${data.additionalMessage}`;
                            }
                        })

                        .catch(error => {
                            // Handle errors
                            console.error('There was a problem with the fetch operation:', error);
                            // Display an error message to the user
                            document.getElementById('availabilityMessage').textContent =
                                'An error occurred while checking doctor availability.';
                            // Disable the booking button
                            document.getElementById('bookButton').disabled = true;
                        });
                }
            }

            // Call the function initially
            checkDoctorAvailability();

            // Add event listeners for changes in appointment time, department name, and doctor dropdown
            document.querySelector('#date').addEventListener('change', checkDoctorAvailability);
            document.querySelector('#department').addEventListener('change', checkDoctorAvailability);
            document.getElementById('doctor').addEventListener('change', checkDoctorAvailability);
        </script>
    </section><!-- End Appointment Section -->
@endsection
