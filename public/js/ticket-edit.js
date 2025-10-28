document.addEventListener('DOMContentLoaded', async function() {
    const container = document.getElementById('ticketFormContainer');

    try {
        const response = await fetch(`/api/tickets/${ticketId}`);

        if (!response.ok) {
            container.innerHTML = '<p>Ticket not found</p>';
            return;
        }

        const ticket = await response.json();

        container.innerHTML = `
            <form id="editTicketForm" class="ticket-form">
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" value="${ticket.title}" required>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="5" required>${ticket.description}</textarea>
                </div>

                <div class="form-group">
                    <label for="priority">Priority</label>
                    <select id="priority" name="priority">
                        <option value="low" ${ticket.priority === 'low' ? 'selected' : ''}>Low</option>
                        <option value="medium" ${ticket.priority === 'medium' ? 'selected' : ''}>Medium</option>
                        <option value="high" ${ticket.priority === 'high' ? 'selected' : ''}>High</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="open" ${ticket.status === 'open' ? 'selected' : ''}>Open</option>
                        <option value="in_progress" ${ticket.status === 'in_progress' ? 'selected' : ''}>In Progress</option>
                        <option value="closed" ${ticket.status === 'closed' ? 'selected' : ''}>Closed</option>
                    </select>
                </div>

                <div id="errorMessage" class="error-message"></div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Ticket</button>
                    <a href="/tickets/${ticketId}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        `;

        const form = document.getElementById('editTicketForm');
        const errorMessage = document.getElementById('errorMessage');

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
                const response = await fetch(`/api/tickets/${ticketId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });

                if (response.ok) {
                    window.location.href = `/tickets/${ticketId}`;
                } else {
                    const data = await response.json();
                    errorMessage.textContent = data.error || 'Failed to update ticket';
                }
            } catch (error) {
                errorMessage.textContent = 'An error occurred. Please try again.';
                console.error('Update ticket error:', error);
            }
        });
    } catch (error) {
        console.error('Failed to load ticket:', error);
        container.innerHTML = '<p>Failed to load ticket</p>';
    }
});
