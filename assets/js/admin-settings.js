/**
 * Redirection Endpoint - Admin Settings JavaScript
 * Handles clipboard functionality for endpoint URL
 */
document.addEventListener('DOMContentLoaded', function() {
	var copyBtn = document.getElementById('copy-endpoint-url');
	var feedback = document.getElementById('copy-feedback');

	if (copyBtn) {
		copyBtn.addEventListener('click', function(e) {
			e.preventDefault();
			var urlText = document.getElementById('redirection-endpoint-url').textContent;

			// Use modern Clipboard API
			navigator.clipboard.writeText(urlText).then(function() {
				// Show success feedback
				feedback.style.display = 'inline';
				copyBtn.textContent = redirectionEndpointAdmin.copiedText;

				// Reset after 2 seconds
				setTimeout(function() {
					feedback.style.display = 'none';
					copyBtn.textContent = redirectionEndpointAdmin.copyText;
				}, 2000);
			}).catch(function(err) {
				console.error('Failed to copy:', err);
				alert(redirectionEndpointAdmin.copyFailedText);
			});
		});
	}
});
