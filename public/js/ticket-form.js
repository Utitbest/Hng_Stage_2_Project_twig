document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('createTicketForm');
    const errorMessage = document.getElementById('errorMessage');

    if (form) {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            errorMessage.textContent = '';

            const formData = {
                title: document.getElementById('title').value,
                description: document.getElementById('description').value,
                priority: document.getElementById('priority').value,
                status: document.getElementById('status').value
            };

            try {
                const response = await fetch('/api/tickets', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });

                if (response.ok) {
                    window.location.href = '/tickets';
                } else {
                    const data = await response.json();
                    errorMessage.textContent = data.error || 'Failed to create ticket';
                }
            } catch (error) {
                errorMessage.textContent = 'An error occurred. Please try again.';
                console.error('Create ticket error:', error);
            }
        });
    }
});
