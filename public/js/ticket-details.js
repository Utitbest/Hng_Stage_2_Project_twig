document.addEventListener('DOMContentLoaded', async function() {
    const container = document.getElementById('ticketDetails');

    try {
        const response = await fetch(`/api/tickets/${ticketId}`);

        if (!response.ok) {
            container.innerHTML = '<p>Ticket not found</p>';
            return;
        }

        const ticket = await response.json();

        container.innerHTML = `
            <div class="ticket-details">
                <div class="ticket-header">
                    <h1>${ticket.title}</h1>
                    <div class="ticket-badges">
                        <span class="badge badge-${ticket.priority}">${ticket.priority}</span>
                        <span class="badge badge-${ticket.status}">${ticket.status}</span>
                    </div>
                </div>
                <div class="ticket-body">
                    <h3>Description</h3>
                    <p>${ticket.description}</p>
                </div>
                <div class="ticket-footer">
                    <a href="/tickets/${ticket.id}/edit" class="btn btn-primary">Edit</a>
                    <button class="btn btn-danger" onclick="deleteTicket('${ticket.id}')">Delete</button>
                    <a href="/tickets" class="btn btn-secondary">Back to Tickets</a>
                </div>
            </div>
        `;
    } catch (error) {
        console.error('Failed to load ticket:', error);
        container.innerHTML = '<p>Failed to load ticket</p>';
    }

    window.deleteTicket = async function(id) {
        if (!confirm('Are you sure you want to delete this ticket?')) {
            return;
        }

        try {
            const response = await fetch(`/api/tickets/${id}`, {
                method: 'DELETE'
            });

            if (response.ok) {
                window.location.href = '/tickets';
            } else {
                alert('Failed to delete ticket');
            }
        } catch (error) {
            console.error('Delete failed:', error);
            alert('Failed to delete ticket');
        }
    };
});
