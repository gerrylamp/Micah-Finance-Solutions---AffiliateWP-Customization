jQuery(document).ready(function($) {
	// Change button + text
	$('.affwp-form.affwp-login-form input[type="submit"]').val('Sign In');
	$('.affwp-lost-password a').text('Forgot your password?');

	// Start with login form visible, register hidden
	$("#affwp-login-form-wrap").show();
	$("#affwp-register-form-wrap").hide();

	// Show only "register" link when login form is visible
	$("#show-login").hide();
	$("#show-register").show();

	function showForm(formId) {
		$("#affiliate-forms > div").hide();
		$(formId).show();

		if (formId === "#affwp-login-form-wrap") {
			$("#show-login").hide();
			$("#show-register").show();
		} else if (formId === "#affwp-register-form-wrap") {
			$("#show-login").show();
			$("#show-register").hide();
		}
	}

	$("#show-login").on("click", function(e) {
		e.preventDefault();
		showForm("#affwp-login-form-wrap");
	});

	$("#show-register").on("click", function(e) {
		e.preventDefault();
		showForm("#affwp-register-form-wrap");
	});
});