<x-dashboard.stat-card
    :titleapp="$users['titleapp']"
    :total="$users['total']"
    :statuses="$users['statuses']"
    :route="$users['route']"
    :icon="$users['icon']" />

<x-dashboard.stat-card 
    :titleapp="$applications['titleapp']"
    :total="$applications['total']"
    :statuses="$applications['statuses']"
    :route="$applications['route']"
    :icon="$applications['icon']" />

<x-dashboard.stat-card 
    :titleapp="$customers['titleapp']"
    :total="$customers['total']"
    :statuses="$customers['statuses']"
    :route="$customers['route']"
    :icon="$customers['icon']" />

<x-dashboard.stat-card 
    :titleapp="$contacts['titleapp']"
    :total="$contacts['total']"
    :active="$contacts['active']"
    :inactive="$contacts['inactive']"
    route="contact.index"
    icon="bi-person-lines-fill" />

<x-dashboard.stat-card
    :titleapp="$countries['titleapp']"
    :total="$countries['total']"
    :active="$countries['active']"
    :inactive="$countries['inactive']"
    route="country.index"
    icon="bi-flag-fill" />

<x-dashboard.stat-card 
    :titleapp="$taxes['titleapp']"
    :total="$taxes['total']"
    :active="$taxes['active']"
    :inactive="$taxes['inactive']"
    route="tax.index"
    icon="bi-receipt" />

<x-dashboard.stat-card
    :titleapp="$todos['titleapp']"
    :total="$todos['total']"
    :active="$todos['active']"
    :inactive="$todos['inactive']"
    route="todo.index"
    icon="bi-receipt" />