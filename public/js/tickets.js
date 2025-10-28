document.addEventListener('DOMContentLoaded', async function() {
    const statusFilter = document.getElementById('statusFilter');
    const priorityFilter = document.getElementById('priorityFilter');
    const ticketsList = document.getElementById('ticketsList');

    let allTickets = [];

    async function loadTickets() {
        try {
            const response = await fetch('/api/tickets');
            allTickets = await response.json();
            renderTickets();
        } catch (error) {
            console.error('Failed to load tickets:', error);
            ticketsList.innerHTML = '<p>Failed to load tickets</p>';
        }
    }

    function renderTickets() {
        const statusValue = statusFilter.value;
        const priorityValue = priorityFilter.value;

        let filtered = allTickets;

        if (statusValue) {
            filtered = filtered.filter(t => t.status === statusValue);
        }

        if (priorityValue) {
            filtered = filtered.filter(t => t.priority === priorityValue);
        }

        if (filtered.length === 0) {
            ticketsList.innerHTML = '<p>No tickets found</p>';
        } else {
            ticketsList.innerHTML = filtered.map(ticket => `
                <div class="ticket-card">
                    <h3><a href="/tickets/${ticket.id}">${ticket.title}</a></h3>
                    <p>${ticket.description}</p>
                    <div class="ticket-meta">
                        <span class="badge badge-${ticket.priority}">${ticket.priority}</span>
                        <span class="badge badge-${ticket.status}">${ticket.status}</span>
                    </div>
                    <div class="ticket-actions">
                        <a href="/tickets/${ticket.id}/edit" class="btn btn-sm">Edit</a>
                        <button class="btn btn-sm btn-danger" onclick="deleteTicket('${ticket.id}')">Delete</button>
                    </div>
                </div>
            `).join('');
        }
    }

    statusFilter.addEventListener('change', renderTickets);
    priorityFilter.addEventListener('change', renderTickets);

    window.deleteTicket = async function(id) {
        if (!confirm('Are you sure you want to delete this ticket?')) {
            return;
        }

        try {
            const response = await fetch(`/api/tickets/${id}`, {
                method: 'DELETE'
            });

            if (response.ok) {
                await loadTickets();
            } else {
                alert('Failed to delete ticket');
            }
        } catch (error) {
            console.error('Delete failed:', error);
            alert('Failed to delete ticket');
        }
    };

    await loadTickets();
});
