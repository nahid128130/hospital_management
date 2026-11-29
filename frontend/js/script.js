// AJAX API URL
let api = "../hospital_management/backend/api.php";

// Show different pages
function showPage(page) {

    $(".page").hide();

    $("#" + page).show();

    if (page == "dashboard") {
        loadDashboard();
    }

    if (page == "patients") {
        loadPatients();
    }

    if (page == "register") {
        loadDoctors();
    }

    if (page == "doctors") {
        searchDoctors();
    }

    if (page == "appointments") {
        loadPatients();
        loadDoctors();
        loadAppointments();
    }
}


// Dashboard
function loadDashboard() {

    $.get(api, {action: "dashboard"}, function(data) {

        $("#totalPatients").text(data.patients);
        $("#totalDoctors").text(data.doctors);
        $("#totalAppointments").text(data.appointments);

    }, "json");
}


// Load Doctors
function loadDoctors() {

    $.get(api, {action: "doctors"}, function(data) {

        let options = '<option value="">Select Doctor</option>';

        data.forEach(function(d) {

            options += `
                <option value="${d.id}">
                    ${escapeHTML(d.name)} - ${escapeHTML(d.specialization)}
                </option>
            `;

        });

        $("#patientDoctor").html(
            '<option value="">No doctor selected</option>' +
            options.substring(options.indexOf('>') + 1)
        );

        $("#appointmentDoctor").html(options);

    }, "json");
}


// Register and Edit Patient
$("#patientForm").submit(function(e) {

    e.preventDefault();

    $.ajax({

        url: api + "?action=save_patient",
        type: "POST",
        data: $(this).serialize(),
        dataType: "json",

        success: function(response) {

            $("#patientMessage").text(response.message);

            if (response.message.includes("successfully")) {

                resetPatientForm();

                loadPatients();
                loadDashboard();

            }

        },

        error: function() {
            $("#patientMessage").text("Something went wrong.");
        }

    });

});


// Reset Patient Form
function resetPatientForm() {

    $("#patientForm")[0].reset();

    $("#patientId").val("");

    $("#saveButton").text("Register Patient");

}


// Load Patient List
function loadPatients() {

    $.get(api, {action: "patients"}, function(data) {

        let rows = "";

        let options = '<option value="">Select Patient</option>';

        data.forEach(function(p) {

            rows += `
                <tr>
                    <td>${p.id}</td>
                    <td>${escapeHTML(p.name)}</td>
                    <td>${p.age}</td>
                    <td>${escapeHTML(p.gender)}</td>
                    <td>${escapeHTML(p.doctor_name || "Not assigned")}</td>

                    <td>
                        <button class="details-btn"
                            onclick="viewPatient(${p.id})">
                            Details
                        </button>

                        <button class="edit-btn"
                            onclick="editPatient(${p.id})">
                            Edit
                        </button>

                        <button class="delete-btn"
                            onclick="deletePatient(${p.id})">
                            Delete
                        </button>
                    </td>
                </tr>
            `;

            options += `
                <option value="${p.id}">
                    ${escapeHTML(p.name)}
                </option>
            `;

        });

        $("#patientList").html(
            rows || '<tr><td colspan="6">No patients found</td></tr>'
        );

        $("#appointmentPatient").html(options);

    }, "json");

}


// View Patient Details
function viewPatient(id) {

    $.get(api, {
        action: "patient_details",
        id: id

    }, function(p) {

        if (!p.id) {
            $("#patientDetails").text("Patient not found.");
            showPage("details");
            return;
        }

        $("#patientDetails").html(`

            <h3>Patient Information</h3>

            <p><b>ID:</b> ${p.id}</p>
            <p><b>Name:</b> ${escapeHTML(p.name)}</p>
            <p><b>Age:</b> ${p.age}</p>
            <p><b>Gender:</b> ${escapeHTML(p.gender)}</p>
            <p><b>Phone:</b> ${escapeHTML(p.phone || "")}</p>
            <p><b>Address:</b> ${escapeHTML(p.address || "")}</p>
            <p><b>Disease:</b> ${escapeHTML(p.disease || "")}</p>
            <p><b>Doctor:</b> ${escapeHTML(p.doctor_name || "Not assigned")}</p>
            <p><b>Specialization:</b> ${escapeHTML(p.specialization || "N/A")}</p>
            <p><b>Registration:</b> ${escapeHTML(p.created_at)}</p>

            <button onclick="showPage('patients')">
                Back to Patients
            </button>

        `);

        showPage("details");

    }, "json");

}


// Edit Patient
function editPatient(id) {

    $.get(api, {
        action: "patient_details",
        id: id

    }, function(p) {

        if (!p.id) {
            alert("Patient not found");
            return;
        }

        showPage("register");

        loadDoctors();

        $("#patientId").val(p.id);

        $("[name='name']").val(p.name);
        $("[name='age']").val(p.age);
        $("[name='gender']").val(p.gender);
        $("[name='phone']").val(p.phone);
        $("[name='address']").val(p.address);
        $("[name='disease']").val(p.disease);

        $("#patientDoctor").val(p.doctor_id || "");

        $("#saveButton").text("Update Patient");

    }, "json");

}


// Delete Patient
function deletePatient(id) {

    if (!confirm("Are you sure you want to delete this patient?")) {
        return;
    }

    $.ajax({

        url: api + "?action=delete_patient",
        type: "POST",
        data: {id: id},
        dataType: "json",

        success: function(response) {

            alert(response.message);

            loadPatients();
            loadDashboard();

        }

    });

}


// Search Doctors
function searchDoctors() {

    let search = $("#doctorSearch").val() || "";

    $.get(api, {
        action: "search_doctor",
        search: search

    }, function(data) {

        let rows = "";

        data.forEach(function(d) {

            rows += `
                <tr>
                    <td>${d.id}</td>
                    <td>${escapeHTML(d.name)}</td>
                    <td>${escapeHTML(d.specialization)}</td>
                    <td>${escapeHTML(d.phone || "")}</td>
                </tr>
            `;

        });

        $("#doctorList").html(
            rows || '<tr><td colspan="4">No doctors found</td></tr>'
        );

    }, "json");

}


// Search while typing
$("#doctorSearch").on("keyup", function() {

    searchDoctors();

});


// Search Patients
$("#patientSearch").on("keyup", function() {

    let value = $(this).val().toLowerCase();

    $("#patientList tr").filter(function() {

        $(this).toggle(
            $(this).text().toLowerCase().includes(value)
        );

    });

});


// Book Appointment
$("#appointmentForm").submit(function(e) {

    e.preventDefault();

    $.ajax({

        url: api + "?action=book_appointment",
        type: "POST",
        data: $(this).serialize(),
        dataType: "json",

        success: function(response) {

            $("#appointmentMessage").text(response.message);

            if (response.message.includes("successfully")) {

                $("#appointmentForm")[0].reset();

                loadAppointments();
                loadDashboard();

            }

        }

    });

});


// Load Appointment List
function loadAppointments() {

    $.get(api, {action: "appointments"}, function(data) {

        let rows = "";

        data.forEach(function(a) {

            rows += `
                <tr>
                    <td>${a.id}</td>
                    <td>${escapeHTML(a.patient_name)}</td>
                    <td>${escapeHTML(a.doctor_name)}</td>
                    <td>${escapeHTML(a.appointment_date)}</td>
                    <td>${escapeHTML(a.appointment_time)}</td>
                    <td>${escapeHTML(a.status)}</td>
                </tr>
            `;

        });

        $("#appointmentList").html(
            rows || '<tr><td colspan="6">No appointments found</td></tr>'
        );

    }, "json");

}


// Basic HTML escaping for displayed database values
function escapeHTML(value) {

    return String(value ?? "").replace(/[&<>"']/g, function(char) {

        return {
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#39;"
        }[char];

    });

}


// Set minimum appointment date
$("#appointmentDate").attr(
    "min",
    new Date().toLocaleDateString("en-CA")
);


// Start dashboard when page loads
$(document).ready(function() {

    showPage("dashboard");

});