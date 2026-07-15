{{-- Reusable UI components showcase: <x-ndit-dashboard::*> and <x-ndit-dashboard-media> --}}
@php
    try {
        $demoMedia = \NextDevIT\NditDashboard\Models\Media::whereNotNull('path')->orderBy('id')->first();
    } catch (\Throwable $e) {
        $demoMedia = null;
    }
    $demoMediaId = $demoMedia?->id;
@endphp

<x-ndit-dashboard::card title="Reusable Components" class="card-outer-section" style="margin-top: 1.25rem; margin-bottom: 1.5rem;">
    <x-slot:description>Drop-in Blade components. Each block below shows the tag you would use to assemble dashboard pages.</x-slot:description>
    <x-slot:actions>
        <x-ndit-dashboard::badge variant="secondary">Additive</x-ndit-dashboard::badge>
        <x-ndit-dashboard::badge variant="success">No new CSS</x-ndit-dashboard::badge>
    </x-slot:actions>

    <div class="stats-grid" style="margin-bottom: 1.5rem;">
        <x-ndit-dashboard::stat label="Revenue" value="$48,230" variant="success" change="+12.4% vs last month" trend="up" />
        <x-ndit-dashboard::stat label="New Signups" value="1,284" variant="primary" change="+6.1% this week" trend="up" />
        <x-ndit-dashboard::stat label="Open Tickets" value="42" variant="warning" change="-3 since yesterday" trend="down" />
        <x-ndit-dashboard::stat label="Error Rate" value="0.18%" variant="danger" change="within target" trend="none" />
        <x-ndit-dashboard::stat label="Avg. Session" value="4m 12s" variant="info" />
    </div>

    <div class="grid-2" style="margin-bottom: 1.5rem;">
        <x-ndit-dashboard::card title="Card with everything">
            <x-slot:description>A header, body, and footer — all optional.</x-slot:description>
            <x-slot:actions>
                <x-ndit-dashboard::badge variant="success">+12%</x-ndit-dashboard::badge>
                <a href="#" class="btn btn-secondary btn-sm" onclick="return false;">Settings</a>
            </x-slot:actions>
            This is the card body. Pass any content here — text, tables, charts, or forms.
            <x-slot:footer>Updated 5 minutes ago</x-slot:footer>
        </x-ndit-dashboard::card>

        <x-ndit-dashboard::card title="Avatars & Badges">
            <div style="display:flex; flex-direction:column; gap:1rem;">
                <div style="display:flex; align-items:center; gap:0.75rem; flex-wrap:wrap;">
                    <x-ndit-dashboard::avatar :user="$user" size="sm" />
                    <x-ndit-dashboard::avatar :user="$user" />
                    <x-ndit-dashboard::avatar :user="$user" size="lg" />
                    <x-ndit-dashboard::avatar :user="$user" size="64px" />
                </div>
                <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                    <x-ndit-dashboard::badge variant="primary">Primary</x-ndit-dashboard::badge>
                    <x-ndit-dashboard::badge variant="success">Success</x-ndit-dashboard::badge>
                    <x-ndit-dashboard::badge variant="warning">Warning</x-ndit-dashboard::badge>
                    <x-ndit-dashboard::badge variant="danger">Danger</x-ndit-dashboard::badge>
                    <x-ndit-dashboard::badge variant="secondary">Secondary</x-ndit-dashboard::badge>
                    <x-ndit-dashboard::badge variant="info">Info</x-ndit-dashboard::badge>
                </div>
            </div>
        </x-ndit-dashboard::card>
    </div>

    <div class="grid-2" style="margin-bottom: 1.5rem;">
        <x-ndit-dashboard::card title="Alerts">
            <div style="display:flex; flex-direction:column; gap:0.75rem;">
                <x-ndit-dashboard::alert variant="success" title="All systems operational">Queues are healthy and latency is stable.</x-ndit-dashboard::alert>
                <x-ndit-dashboard::alert variant="warning" title="Heads up">A few records are waiting for approval.</x-ndit-dashboard::alert>
                <x-ndit-dashboard::alert variant="error" title="Action required">Storage is nearing its limit.</x-ndit-dashboard::alert>
                <x-ndit-dashboard::alert variant="info" title="Did you know?">You can publish any of these components to override them.</x-ndit-dashboard::alert>
            </div>
        </x-ndit-dashboard::card>

        <x-ndit-dashboard::card title="Progress">
            <div style="display:flex; flex-direction:column; gap:1rem;">
                <x-ndit-dashboard::progress :value="72" variant="success" label="Onboarding Flow" show-label />
                <x-ndit-dashboard::progress :value="44" variant="warning" label="Audit Log" show-label />
                <x-ndit-dashboard::progress :value="18" variant="primary" label="Billing Webhooks" show-label />
                <x-ndit-dashboard::progress :value="91" variant="info" />
                <x-ndit-dashboard::progress :value="100" variant="success" />
            </div>
        </x-ndit-dashboard::card>
    </div>

    <div class="grid-2" style="margin-bottom: 1.5rem;">
        <x-ndit-dashboard::card title="Toggles">
            <div style="display:flex; flex-direction:column; gap:1rem;">
                <x-ndit-dashboard::toggle name="email_digest" label="Email digest" checked />
                <x-ndit-dashboard::toggle name="two_factor" label="Two-factor auth" />
                <x-ndit-dashboard::toggle name="maintenance" label="Maintenance mode" disabled />
                <div style="display:flex; align-items:center; gap:0.75rem; flex-wrap:wrap;">
                    <x-ndit-dashboard::toggle name="dnd" checked />
                    <x-ndit-dashboard::badge variant="warning">no label, on</x-ndit-dashboard::badge>
                </div>
                <div style="display:flex; align-items:center; gap:1rem; flex-wrap:wrap; margin-top:0.25rem;">
                    <x-ndit-dashboard::toggle name="c1" label="Primary" color="primary" checked />
                    <x-ndit-dashboard::toggle name="c2" label="Success" color="success" checked />
                    <x-ndit-dashboard::toggle name="c3" label="Warning" color="warning" checked />
                    <x-ndit-dashboard::toggle name="c4" label="Danger" color="danger" checked />
                    <x-ndit-dashboard::toggle name="c5" label="Info" color="info" checked />
                </div>
                <div style="display:flex; align-items:center; gap:1rem; flex-wrap:wrap;">
                    <x-ndit-dashboard::toggle name="c6" label="Primary" color="primary" />
                    <x-ndit-dashboard::toggle name="c7" label="Success" color="success" />
                    <x-ndit-dashboard::toggle name="c8" label="Danger" color="danger" />
                </div>
            </div>
        </x-ndit-dashboard::card>

        <x-ndit-dashboard::card title="Mixed Controls">
            <div style="display:flex; flex-direction:column; gap:1rem;">
                <x-ndit-dashboard::toggle name="sync" label="Auto-sync" checked />
                <div style="display:flex; align-items:center; justify-content:space-between; gap:0.75rem;">
                    <span class="toggle-text">Notifications</span>
                    <x-ndit-dashboard::toggle name="notifications" checked />
                </div>
                <div style="display:flex; align-items:center; justify-content:space-between; gap:0.75rem;">
                    <span class="toggle-text">Dark mode</span>
                    <x-ndit-dashboard::toggle name="dark_mode" />
                </div>
            </div>
        </x-ndit-dashboard::card>
    </div>

    <div class="grid-2" style="margin-bottom: 1.5rem;">
        <x-ndit-dashboard::card title="Checkboxes">
            <div style="display:flex; flex-direction:column; gap:1rem;">
                <x-ndit-dashboard::checkbox name="cb_email_digest" label="Email digest" checked />
                <x-ndit-dashboard::checkbox name="cb_two_factor" label="Two-factor auth" />
                <x-ndit-dashboard::checkbox name="cb_maintenance" label="Maintenance mode" disabled />
                <div style="display:flex; align-items:center; gap:0.75rem; flex-wrap:wrap;">
                    <x-ndit-dashboard::checkbox name="cb_dnd" checked />
                    <x-ndit-dashboard::badge variant="warning">no label, on</x-ndit-dashboard::badge>
                </div>
                <div style="display:flex; align-items:center; gap:1rem; flex-wrap:wrap; margin-top:0.25rem;">
                    <x-ndit-dashboard::checkbox name="cb_c1" label="Primary" color="primary" checked />
                    <x-ndit-dashboard::checkbox name="cb_c2" label="Success" color="success" checked />
                    <x-ndit-dashboard::checkbox name="cb_c3" label="Warning" color="warning" checked />
                    <x-ndit-dashboard::checkbox name="cb_c4" label="Danger" color="danger" checked />
                    <x-ndit-dashboard::checkbox name="cb_c5" label="Info" color="info" checked />
                </div>
                <div style="display:flex; align-items:center; gap:1rem; flex-wrap:wrap;">
                    <x-ndit-dashboard::checkbox name="cb_c6" label="Primary" color="primary" />
                    <x-ndit-dashboard::checkbox name="cb_c7" label="Success" color="success" />
                    <x-ndit-dashboard::checkbox name="cb_c8" label="Danger" color="danger" />
                </div>
            </div>
        </x-ndit-dashboard::card>

        <x-ndit-dashboard::card title="Checkbox Groups">
            <div style="display:flex; flex-direction:column; gap:0.75rem;">
                <x-ndit-dashboard::checkbox name="cb_feature_api" label="API access" color="primary" checked />
                <x-ndit-dashboard::checkbox name="cb_feature_webhooks" label="Webhooks" color="success" />
                <x-ndit-dashboard::checkbox name="cb_feature_exports" label="Bulk exports" color="warning" />
                <x-ndit-dashboard::checkbox name="cb_feature_audit" label="Audit logging" color="info" checked />
            </div>
        </x-ndit-dashboard::card>
    </div>

    <div class="grid-2" style="margin-bottom: 1.5rem;">
        <x-ndit-dashboard::card title="Indeterminate State">
            <div style="display:flex; flex-direction:column; gap:1rem;">
                <x-ndit-dashboard::checkbox name="cb_indet_default" label="Default indeterminate" indeterminate />
                <div style="display:flex; align-items:center; gap:1rem; flex-wrap:wrap;">
                    <x-ndit-dashboard::checkbox name="cb_indet_p" label="Primary" color="primary" indeterminate />
                    <x-ndit-dashboard::checkbox name="cb_indet_s" label="Success" color="success" indeterminate />
                    <x-ndit-dashboard::checkbox name="cb_indet_w" label="Warning" color="warning" indeterminate />
                    <x-ndit-dashboard::checkbox name="cb_indet_d" label="Danger" color="danger" indeterminate />
                    <x-ndit-dashboard::checkbox name="cb_indet_i" label="Info" color="info" indeterminate />
                </div>
            </div>
        </x-ndit-dashboard::card>
    </div>

    <div class="grid-2" style="margin-bottom: 1.5rem;">
        <x-ndit-dashboard::card title="Dropdowns">
            <div style="display:flex; gap:1rem; flex-wrap:wrap; align-items:flex-start;">
                <x-ndit-dashboard::dropdown>
                    <x-slot:trigger>
                        <button type="button" class="btn btn-primary btn-sm">
                            Actions
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;margin-left:0.25rem;"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                    </x-slot:trigger>
                    <x-ndit-dashboard::dropdown-item icon='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>' href="#">Profile</x-ndit-dashboard::dropdown-item>
                    <x-ndit-dashboard::dropdown-item icon='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317a2 2 0 013.35 0 2 2 0 003.05 1.276 2 2 0 012.79 2.79 2 2 0 001.276 3.05 2 2 0 010 3.35 2 2 0 00-1.276 3.05 2 2 0 01-2.79 2.79 2 2 0 00-3.05 1.276 2 2 0 01-3.35 0 2 2 0 00-3.05-1.276 2 2 0 01-2.79-2.79 2 2 0 00-1.276-3.05 2 2 0 010-3.35 2 2 0 001.276-3.05 2 2 0 012.79-2.79 2 2 0 003.05-1.276z"/><circle cx="12" cy="12" r="3"/></svg>' href="#">Settings</x-ndit-dashboard::dropdown-item>
                    <x-ndit-dashboard::dropdown-item href="#">Billing (No Icon)</x-ndit-dashboard::dropdown-item>
                    <x-ndit-dashboard::dropdown-divider />
                    <x-ndit-dashboard::dropdown-item variant="danger" icon='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>'>Sign out</x-ndit-dashboard::dropdown-item>
                </x-ndit-dashboard::dropdown>

                <x-ndit-dashboard::dropdown align="end">
                    <x-slot:trigger>
                        <button type="button" class="btn btn-secondary btn-sm">Align end</button>
                    </x-slot:trigger>
                    <x-ndit-dashboard::dropdown-item>Open</x-ndit-dashboard::dropdown-item>
                    <x-ndit-dashboard::dropdown-item>Duplicate</x-ndit-dashboard::dropdown-item>
                    <x-ndit-dashboard::dropdown-divider />
                    <x-ndit-dashboard::dropdown-item variant="danger">Delete</x-ndit-dashboard::dropdown-item>
                </x-ndit-dashboard::dropdown>

                <x-ndit-dashboard::dropdown align="center">
                    <x-slot:trigger>
                        <span class="badge badge-info" style="cursor:pointer;">Hover/Click</span>
                    </x-slot:trigger>
                    <x-ndit-dashboard::dropdown-item>Centered item</x-ndit-dashboard::dropdown-item>
                    <x-ndit-dashboard::dropdown-item>Another</x-ndit-dashboard::dropdown-item>
                </x-ndit-dashboard::dropdown>
            </div>
        </x-ndit-dashboard::card>

        <x-ndit-dashboard::card title="Default Trigger">
            <p class="page-description" style="margin:0 0 1rem;">Omit the trigger slot to get a default button. Use <code>title="…"</code> to change its label.</p>
            <div style="display:flex; gap:1rem; flex-wrap:wrap; align-items:flex-start;">
                <x-ndit-dashboard::dropdown>
                    <x-ndit-dashboard::dropdown-item>First</x-ndit-dashboard::dropdown-item>
                    <x-ndit-dashboard::dropdown-item>Second</x-ndit-dashboard::dropdown-item>
                </x-ndit-dashboard::dropdown>

                <x-ndit-dashboard::dropdown title="Export">
                    <x-ndit-dashboard::dropdown-item onclick="alert('Exporting as CSV…')">Export as CSV</x-ndit-dashboard::dropdown-item>
                    <x-ndit-dashboard::dropdown-item onclick="alert('Exporting as JSON…')">Export as JSON</x-ndit-dashboard::dropdown-item>
                    <x-ndit-dashboard::dropdown-divider />
                    <x-ndit-dashboard::dropdown-item variant="danger" onclick="alert('Cancelled export')">Cancel</x-ndit-dashboard::dropdown-item>
                </x-ndit-dashboard::dropdown>
            </div>
        </x-ndit-dashboard::card>
    </div>

    <div class="grid-2" style="margin-bottom: 1.5rem;">
        <x-ndit-dashboard::card title="Selects">
            <div style="display:flex; flex-direction:column; gap:1rem;">
                <x-ndit-dashboard::select name="country" label="Country" placeholder="Choose a country" value="bd" :options="['us' => 'United States', 'bd' => 'Bangladesh', 'uk' => 'United Kingdom', 'ca' => 'Canada']" />

                <x-ndit-dashboard::select name="role" label="Role" size="sm" icon='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>' :options="['admin' => 'Administrator', 'editor' => 'Editor', 'viewer' => 'Viewer']" hint="Controls what this user can access." />

                <x-ndit-dashboard::select name="timezone" label="Timezone" required>
                    <option value="" disabled hidden>Select…</option>
                    <option value="utc">UTC</option>
                    <option value="est" selected>EST (New York)</option>
                    <option value="bst">BST (London)</option>
                </x-ndit-dashboard::select>
            </div>
        </x-ndit-dashboard::card>

        <x-ndit-dashboard::card title="Select States">
            <div style="display:flex; flex-direction:column; gap:1rem;">
                <x-ndit-dashboard::select name="large" label="Large size" size="lg" :options="['a' => 'Option A', 'b' => 'Option B']" />

                <x-ndit-dashboard::select name="err" label="With error" variant="error" error="Please select a valid option." :options="['a' => 'Option A', 'b' => 'Option B']" />

                <x-ndit-dashboard::select name="dis" label="Disabled" disabled :options="['a' => 'Option A', 'b' => 'Option B']" />

                <x-ndit-dashboard::select name="tags" label="Multiple" multiple :value="['php', 'js']" :options="['php' => 'PHP', 'js' => 'JavaScript', 'go' => 'Go', 'rb' => 'Ruby']" />
            </div>
        </x-ndit-dashboard::card>
    </div>

    <x-ndit-dashboard::card title="Media">
        <x-slot:actions>
            <x-ndit-dashboard::badge variant="info">class-based</x-ndit-dashboard::badge>
        </x-slot:actions>
        @if($demoMediaId)
            <div style="display:flex; gap:1rem; flex-wrap:wrap; align-items:flex-start;">
                <div style="text-align:center;">
                    <x-ndit-dashboard-media :media="$demoMedia" width="160" height="120" rounded="md" />
                    <div style="margin-top:0.5rem; font-size:0.8125rem; color:var(--muted-foreground);">webp &middot; md</div>
                </div>
                <div style="text-align:center;">
                    <x-ndit-dashboard-media :media="$demoMedia" variant="thumb" width="120" height="120" circle />
                    <div style="margin-top:0.5rem; font-size:0.8125rem; color:var(--muted-foreground);">thumb &middot; circle</div>
                </div>
                <div style="text-align:center;">
                    <x-ndit-dashboard-media :media="$demoMedia" variant="original" width="240" height="135" rounded="lg" alt="Hero banner" show-title />
                    <div style="margin-top:0.5rem; font-size:0.8125rem; color:var(--muted-foreground);">original &middot; lg</div>
                </div>
            </div>
        @else
            <p class="page-description" style="margin:0;">Upload an image in the Media library to see <code>&lt;x-ndit-dashboard-media&gt;</code> rendered here.</p>
        @endif
    </x-ndit-dashboard::card>

    {{-- Data Tables --}}
    @php
        $defaultTableData = collect([
            ['name' => 'Alice Johnson', 'email' => 'alice@example.com', 'role' => 'Admin', 'status' => '<span class="badge badge-success">Active</span>'],
            ['name' => 'Bob Smith', 'email' => 'bob@example.com', 'role' => 'Editor', 'status' => '<span class="badge badge-success">Active</span>'],
            ['name' => 'Carol White', 'email' => 'carol@example.com', 'role' => 'Viewer', 'status' => '<span class="badge badge-warning">Invited</span>'],
            ['name' => 'Dan Brown', 'email' => 'dan@example.com', 'role' => 'Editor', 'status' => '<span class="badge badge-danger">Suspended</span>'],
        ]);
    @endphp
    <div style="margin-top: 1.5rem;">
    <x-ndit-dashboard::data-table
        title="Data Table (default, hover)"
        description="Auto-generated from a collection with column definitions."
        :collection="$defaultTableData"
        :columns="[
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'email', 'label' => 'Email'],
            ['key' => 'role', 'label' => 'Role'],
            ['key' => 'status', 'label' => 'Status', 'align' => 'right'],
        ]"
    />

    </div>

    <div class="grid-2" style="margin-top: 1.5rem; margin-bottom: 1.5rem;">
        <x-ndit-dashboard::data-table
            title="Striped"
            striped
            :collection="collect([
                ['item' => 'Alpha', 'value' => '$1,200'],
                ['item' => 'Beta', 'value' => '$3,400'],
                ['item' => 'Gamma', 'value' => '$2,100'],
            ])"
            :columns="['item' => 'Item', 'value' => 'Value']"
        />

        <x-ndit-dashboard::data-table
            title="Bordered"
            variant="bordered"
            :collection="collect([
                ['key' => 'APP_NAME', 'val' => 'Ndit Dashboard'],
                ['key' => 'APP_ENV', 'val' => 'local'],
                ['key' => 'APP_DEBUG', 'val' => 'true'],
            ])"
            :columns="[
                ['key' => 'key', 'label' => 'Variable', 'class' => 'font-mono'],
                ['key' => 'val', 'label' => 'Value', 'class' => 'font-mono'],
            ]"
        />
    </div>

    <div class="grid-2" style="margin-bottom: 1.5rem;">
        <x-ndit-dashboard::data-table
            title="Compact"
            variant="compact"
            :collection="collect([
                ['name' => 'Page A', 'visits' => 1200],
                ['name' => 'Page B', 'visits' => 3400],
                ['name' => 'Page C', 'visits' => 2100],
            ])"
            :columns="[
                ['key' => 'name', 'label' => 'Page'],
                ['key' => 'visits', 'label' => 'Visits', 'align' => 'right'],
            ]"
        />

        <x-ndit-dashboard::data-table
            title="Minimal, No Hover"
            variant="minimal"
            :hover="false"
            :collection="collect([
                ['metric' => 'Uptime', 'value' => '99.97%'],
                ['metric' => 'Errors', 'value' => '0.02%'],
                ['metric' => 'Avg.', 'value' => '240ms'],
            ])"
            :columns="[
                ['key' => 'metric', 'label' => 'Metric'],
                ['key' => 'value', 'label' => 'Value', 'align' => 'right'],
            ]"
        />
    </div>

    <x-ndit-dashboard::data-table
        title="Custom Slot (full table markup)"
        description="Pass your own &lt;thead&gt; and &lt;tbody&gt; via the default slot."
        :striped="true"
    >
        <thead>
            <tr>
                <th>Widget</th>
                <th>Status</th>
                <th style="text-align:right;">Price</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Pro Plan</strong></td>
                <td><span class="badge badge-success">Active</span></td>
                <td style="text-align:right;">$29/mo</td>
            </tr>
            <tr>
                <td><strong>Enterprise</strong></td>
                <td><span class="badge badge-warning">Pending</span></td>
                <td style="text-align:right;">$99/mo</td>
            </tr>
        </tbody>
    </x-ndit-dashboard::data-table>
</x-ndit-dashboard::card>
