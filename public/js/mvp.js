'use strict';

const TicketModel = Backbone.Model.extend({});
const TicketCollection = Backbone.Collection.extend({
    model: TicketModel
});

const TicketView = Backbone.View.extend({
    el: '#mvp',
    events: {
        'change .status': 'statusChanged',
        'change .priority': 'priorityChanged',
        'click .reload': 'reload'
    },
    statusChanged() {
        this.trigger('filter:status', this.$('.status').val());
    },
    priorityChanged() {
        this.trigger('filter:priority', this.$('.priority').val());
    },
    reload() {
        this.trigger('reload');
    },
    setMessage(text) {
        this.$('.message').text(text);
    },
    renderItems(rows) {
        const list = this.$('.items').empty();
        if (rows.length === 0) {
            list.append($('<li>').text('Tidak ada tiket pada filter halaman ini.'));
            return;
        }
        rows.forEach(row => {
            list.append(
                $('<li>').text(row.title + ' | ' + row.status + ' | ' + row.priority)
            );
        });
    }
});

class TicketPresenter {
    constructor(model, view, repository) {
        this.model = model;
        this.view = view;
        this.repository = repository;
        this.status = '';
        this.priority = '';

        view.on('filter:status', value => {
            this.status = value;
            this.render();
        });
        view.on('filter:priority', value => {
            this.priority = value;
            this.render();
        });
        view.on('reload', () => this.load());
    }

    render() {
        const rows = this.model.toJSON().filter(row => {
            const matchStatus = !this.status || row.status === this.status;
            const matchPriority = !this.priority || row.priority === this.priority;
            return matchStatus && matchPriority;
        });
        this.view.renderItems(rows);
    }

    async load() {
        this.view.setMessage('Memuat...');
        try {
            const payload = await this.repository.list();
            this.model.reset(payload.data);
            this.render();
            this.view.setMessage(
                `Halaman ${payload.meta.current_page}/${payload.meta.last_page}; ` +
                `${payload.meta.total} tiket total. Filter berlaku pada halaman ini.`
            );
        } catch (error) {
            this.model.reset([]);
            this.render();
            this.view.setMessage(error.message);
        }
    }
}

const ticketRepository = {
    async list() {
        const response = await fetch('/api/tickets', {
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json' }
        });
        if (!response.ok) throw new Error('Gagal memuat: HTTP ' + response.status);
        return response.json();
    }
};

const ticketPresenter = new TicketPresenter(
    new TicketCollection(),
    new TicketView(),
    ticketRepository
);
ticketPresenter.load();

window.TicketPresenter = TicketPresenter;
window.TicketCollection = TicketCollection;
