document.addEventListener('DOMContentLoaded', async function() {
    try {
        const response = await fetch('/api/tickets');
        const tickets = await response.json();

        const totalTickets = tickets.length;
        const openTickets = tickets.filter(t => t.status === 'open').length;
        const closedTickets = tickets.filter(t => t.status === 'closed').length;

        document.getElementById('totalTickets').textContent = totalTickets;
        document.getElementById('openTickets').textContent = openTickets;
        document.getElementById('closedTickets').textContent = closedTickets;

        const ticketsList = document.getElementById('ticketsList');

        if (tickets.length === 0) {
            ticketsList.innerHTML = '<p>No tickets found. <a href="/tickets/create">Create your first ticket</a></p>';
        } else {
            const recentTickets = tickets.slice(0, 5);
            ticketsList.innerHTML = recentTickets.map(ticket => `
                <div class="ticket-card">
                    <h3><a href="/tickets/${ticket.id}">${ticket.title}</a></h3>
                    <p>${ticket.description}</p>
                    <div class="ticket-meta">
                        <span class="badge badge-${ticket.priority}">${ticket.priority}</span>
                        <span class="badge badge-${ticket.status}">${ticket.status}</span>
                    </div>
                </div>
            `).join('');
        }
    } catch (error) {
        console.error('Failed to load tickets:', error);
        document.getElementById('ticketsList').innerHTML = '<p>Failed to load tickets</p>';
    }
});
