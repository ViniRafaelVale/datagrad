@extends('layouts.app')

@section('content')
  <div class="h4 my-3">Relatório Artigo 76 - Prazo máximo</div>

  <p class="text-muted">
    Alunos que ultrapassaram o prazo máximo de duração do curso (programa reativado com prazo máximo expirado).
  </p>

  <form method="POST" action="{{ route('graduacao.relatorio.prazo-maximo.post') }}" class="form-inline mb-3">
    @csrf
    <label class="mr-2" for="ano">Semestre de apuração</label>
    <select name="ano" id="ano" class="form-control mr-2" required>
      @foreach ($anos as $a)
        <option value="{{ $a }}" @selected(old('ano', request('ano', $anoPadrao)) == $a)>{{ $a }}</option>
      @endforeach
    </select>
    <select name="semestre" id="semestre" class="form-control mr-3" required>
      @foreach ([1, 2] as $s)
        <option value="{{ $s }}" @selected(old('semestre', request('semestre', $semestrePadrao)) == $s)>{{ $s }}º semestre</option>
      @endforeach
    </select>

    <label class="mr-2" for="codcur">Curso</label>
    <select name="codcur" id="codcur" class="form-control mr-3">
      <option value="">Todos os cursos</option>
      @foreach ($cursos as $c)
        <option value="{{ $c['codcur'] }}" @selected(old('codcur', request('codcur', $codcur)) == $c['codcur'])>
          {{ $c['codcur'] }} - {{ $c['nomcur'] }}
        </option>
      @endforeach
    </select>

    <button type="submit" class="btn btn-primary">Gerar</button>
  </form>

  @if (!is_null($alunos))
    <div class="mb-2">
      <b>{{ count($alunos) }}</b> aluno(s) no semestre de apuração
      {{ substr($semAtual, 0, 4) }}/{{ substr($semAtual, 4, 1) }}.
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-sm table-striped">
        <thead>
          <tr>
            <th rowspan="2">Nº USP</th>
            <th rowspan="2">Nome</th>
            <th rowspan="2">E-mail do aluno</th>
            <th rowspan="2">Prof. tutor</th>
            <th rowspan="2">E-mail do tutor</th>
            <th rowspan="2">Curso</th>
            <th rowspan="2">Ano de ingresso</th>
            <th colspan="3" class="text-center">Créditos</th>
            <th colspan="2" class="text-center">Semestres</th>
            <th rowspan="2">Duração máx. do curso</th>
            <th rowspan="2">Habilitações abertas</th>
          </tr>
          <tr>
            <th>Matric.</th>
            <th>Aprov.</th>
            <th>Disp.</th>
            <th>Cursados</th>
            <th>Trancados</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($alunos as $a)
            <tr>
              <td>{{ $a['numusp'] }}</td>
              <td>{{ $a['nome'] }}</td>
              <td>{{ $a['email_aluno'] }}</td>
              <td>{{ $a['prof_tutor'] }}</td>
              <td>{{ $a['email_tutor'] }}</td>
              <td>{{ $a['curso'] }}</td>
              <td>{{ $a['ano_ingresso'] }}</td>
              <td>{{ $a['creditos_matric'] }}</td>
              <td>{{ $a['creditos_aprov'] }}</td>
              <td>{{ $a['creditos_disp'] }}</td>
              <td>{{ $a['semestres_curs'] }}</td>
              <td>{{ $a['semestres_tranc'] }}</td>
              <td>{{ $a['duracao_max_curso'] }}</td>
              <td>{{ $a['habilitacoes_abertas'] }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="14" class="text-center">Nenhum aluno encontrado para os filtros informados.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  @endif
@endsection