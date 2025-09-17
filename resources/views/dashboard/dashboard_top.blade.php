<x-dashboard.stat-card
    title="Users" 
    :title="$users['title']"
    :total="$users['total']"
    :statuses="$users['statuses']"
    :route="$users['route']"
    :icon="$users['icon']" />

<x-dashboard.stat-card 
    title="Applications" 
    :title="$applications['title']"
    :total="$applications['total']"
    :statuses="$applications['statuses']"
    :route="$applications['route']"
    :icon="$applications['icon']" />

<x-dashboard.stat-card 
    title="Customers" 
    :title="$customers['title']"
    :total="$customers['total']"
    :statuses="$customers['statuses']"
    :route="$customers['route']"
    :icon="$customers['icon']" />

<x-dashboard.stat-card 
    title="Contacts"
    :total="$contacts['total']"
    :active="$contacts['active']"
    :inactive="$contacts['inactive']"
    route="contact.index"
    icon="bi-person-lines-fill" />

<x-dashboard.stat-card 
    title="Countries"
    :total="$countries['total']"
    :active="$countries['active']"
    :inactive="$countries['inactive']"
    route="country.index"
    icon="bi-flag-fill" />

<x-dashboard.stat-card 
    title="Taxes"
    :total="$taxes['total']"
    :active="$taxes['active']"
    :inactive="$taxes['inactive']"
    route="tax.index"
    icon="bi-receipt" />

<x-dashboard.stat-card
	title="Projects"
    :title="$projects['title']"
    :total="$projects['total']"
    :statuses="$projects['statuses']"
    :route="$projects['route']"
    :icon="$projects['icon']" />

<x-dashboard.stat-card 
    title="ToDo"
    :total="$todos['total']"
    :active="$todos['active']"
    :inactive="$todos['inactive']"
    route="todo.index"
    icon="bi-receipt" />

<!-- <x-dashboard.stat-card
	title="Invoices"
	:title="$invoices['title']"
    :total="$invoices['total']"
    :statuses="$invoices['statuses']"
    :route="$invoices['route']"
    :icon="$invoices['icon']" /> -->
