@extends('layouts.app')

@section('content')

<div class="container">
    <h2 class="mb-4">Historique des Actions (Audit)</h2>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Action</th>
                <th>Date</th>
                <th>Fournisseur</th>
                <th>Produit</th>
                <th>Ancienne Qté</th>
                <th>Nouvelle Qté</th>
                <th>Utilisateur</th>
            </tr>
        </thead>
        <tbody>
            @forelse($audits as $audit)
                <tr>
                    <td>
                        @if($audit->type_action == 'INSERT')
                            <span class="badge bg-success">INSERT</span>
                        @elseif($audit->type_action == 'UPDATE')
                            <span class="badge bg-warning text-dark">UPDATE</span>
                        @else
                            <span class="badge bg-danger">DELETE</span>
                        @endif
                    </td>
                    <td>{{ $audit->date_action }}</td>
                    <td>{{ $audit->nom_fournisseur }}</td>
                    <td>{{ $audit->design_produit }}</td>
                    <td>{{ $audit->qteentree_ancien ?? '-' }}</td>
                    <td>{{ $audit->qteentree_nouv ?? '-' }}</td>
                    <td>{{ $audit->utilisateur }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">
                        Aucune action enregistrée
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <hr>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="alert alert-success text-center">
                <strong>Insertions :</strong> {{ $nbInsert }}
            </div>
        </div>

        <div class="col-md-4">
            <div class="alert alert-warning text-center">
                <strong>Modifications :</strong> {{ $nbUpdate }}
            </div>
        </div>

        <div class="col-md-4">
            <div class="alert alert-danger text-center">
                <strong>Suppressions :</strong> {{ $nbDelete }}
            </div>
        </div>
    </div>

</div>

@endsection