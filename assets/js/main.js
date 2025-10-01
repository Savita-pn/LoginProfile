// Common JS for dummy register/login/profile
$(document).ready(function() {

    // Dummy Registration
    $('#registerForm')?.submit(function(e){
        e.preventDefault();
        let name = $('#name').val();
        let email = $('#email').val();
        let password = $('#password').val();

        // Save to sessionStorage
        sessionStorage.setItem('userName', name);
        sessionStorage.setItem('userEmail', email);
        sessionStorage.setItem('userPassword', password);
        sessionStorage.setItem('userCreated', new Date().toISOString().split('T')[0]);

        alert('Registration successful!');
        window.location.href = 'login.html';
    });

    // Dummy Login
    $('#loginForm')?.submit(function(e){
        e.preventDefault();
        let email = $('#email').val();
        let password = $('#password').val();

        // Check against sessionStorage
        let storedEmail = sessionStorage.getItem('userEmail');
        let storedPassword = sessionStorage.getItem('userPassword');

        if(email && password) {
            // Dummy: any email/password works
            sessionStorage.setItem('userName', email.split('@')[0]);
            sessionStorage.setItem('userEmail', email);
            sessionStorage.setItem('userCreated', sessionStorage.getItem('userCreated') || '2025-10-01');

            alert('Login successful!');
            window.location.href = 'profile.html';
        } else {
            alert('Please enter email and password');
        }
    });

    // Profile Page
    if($('#userName').length){
        let name = sessionStorage.getItem('userName') || 'User';
        let email = sessionStorage.getItem('userEmail') || 'user@example.com';
        let created = sessionStorage.getItem('userCreated') || '2025-10-01';

        $('#userName').text(name);
        $('#userEmail').text(email);
        $('#userCreated').text(created);
    }

    // Logout
    $('#logoutBtn')?.click(function(){
        sessionStorage.clear();
        window.location.href = 'login.html';
    });

    // Edit Profile
    $('#editProfileBtn')?.click(function(){
        let nameSpan = $('#userName');
        let emailSpan = $('#userEmail');

        let nameInput = $('<input>').attr({type:'text', id:'editName'}).val(nameSpan.text()).addClass('form-control mb-2');
        let emailInput = $('<input>').attr({type:'email', id:'editEmail'}).val(emailSpan.text()).addClass('form-control mb-2');

        nameSpan.replaceWith(nameInput);
        emailSpan.replaceWith(emailInput);

        let btn = $(this);
        btn.text('Save Changes').removeClass('btn-warning').addClass('btn-success');

        btn.off('click').click(function(){
            let newName = $('#editName').val();
            let newEmail = $('#editEmail').val();

            sessionStorage.setItem('userName', newName);
            sessionStorage.setItem('userEmail', newEmail);

            let updatedNameSpan = $('<span>').attr('id','userName').text(newName);
            let updatedEmailSpan = $('<span>').attr('id','userEmail').text(newEmail);

            $('#editName').replaceWith(updatedNameSpan);
            $('#editEmail').replaceWith(updatedEmailSpan);

            btn.text('Edit Profile').removeClass('btn-success').addClass('btn-warning');

            // Restore edit functionality
            btn.off('click').click(arguments.callee);
        });
    });

});
