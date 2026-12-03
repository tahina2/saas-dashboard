<x-app-layout>

    <x-slot name="header">

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tableau de bord</h2>

    </x-slot>



    <div class="py-12">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">



            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div class="bg-white p-6 rounded-lg shadow">

                    <p class="text-sm text-gray-500">Abonnés actifs</p>

                    <p class="text-3xl font-bold">{{ $activeCount }}</p>

                </div>

                <div class="bg-white p-6 rounded-lg shadow">

                    <p class="text-sm text-gray-500">Revenu mensuel</p>

                    <p class="text-3xl font-bold">{{ number_format($mrr, 2, ',', ' ') }} €</p>

                </div>

                <div class="bg-white p-6 rounded-lg shadow">

                    <p class="text-sm text-gray-500">Taux de résiliation</p>

                    <p class="text-3xl font-bold">{{ $churnRate }} %</p>

                </div>

            </div>

            
<form method="GET" action="{{ route('dashboard') }}"

      class="bg-white p-4 rounded-lg shadow flex flex-wrap gap-4 items-end">

    <div>

        <label class="block text-sm text-gray-500 mb-1">Plan</label>

        <select name="plan_id" class="border-gray-300 rounded-md">

            <option value="">Tous les plans</option>

            @foreach ($plans as $plan)

                <option value="{{ $plan->id }}" @selected($planId == $plan->id)>{{ $plan->name }}</option>

            @endforeach

        </select>

    </div>



    <div>

        <label class="block text-sm text-gray-500 mb-1">Période</label>

        <select name="days" class="border-gray-300 rounded-md">

            <option value="">Toute la période</option>

            @foreach ([30 => '30 derniers jours', 90 => '90 derniers jours', 365 => '12 derniers mois'] as $value => $label)

                <option value="{{ $value }}" @selected($days == $value)>{{ $label }}</option>

            @endforeach

        </select>

    </div>



    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md">Filtrer</button>

    <a href="{{ route('dashboard') }}" class="text-sm text-gray-500 underline">Réinitialiser</a>

</form>

             
          <div class="bg-white p-6 rounded-lg shadow">

    <h3 class="font-semibold mb-4">Nouveaux abonnements par mois</h3>

    <div class="h-64">

        <canvas id="subscriptionsChart"></canvas>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        new Chart(document.getElementById('subscriptionsChart'), {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Nouveaux abonnements',
                    data: @json($chartData),
                    backgroundColor: '#6366f1',
                }],
            },
            options: {
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
            },
        });
    });
</script>

<script>

    new Chart(document.getElementById('subscriptionsChart'), {

        type: 'bar',

        data: {

            labels: @json($chartLabels),

            datasets: [{

                label: 'Nouveaux abonnements',

                data: @json($chartData),

                backgroundColor: '#6366f1',

            }],

        },

        options: {

            maintainAspectRatio: false,

            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },

        },

    });

</script>




            <div class="bg-white p-6 rounded-lg shadow">

                <h3 class="font-semibold mb-4">Derniers abonnements</h3>

                <table class="w-full text-left text-sm">

                    <thead>

                        <tr class="text-gray-500 border-b">

                            <th class="py-2">Client</th>

                            <th>Plan</th>

                            <th>Statut</th>

                            <th>Début</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach ($latest as $subscription)

                            <tr class="border-b">

                                <td class="py-2">{{ $subscription->customer->name }}</td>

                                <td>{{ $subscription->plan->name }}</td>

                                <td>{{ $subscription->status }}</td>

                                <td>{{ $subscription->started_at->format('d/m/Y') }}</td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>



        </div>

    </div>

</x-app-layout>



