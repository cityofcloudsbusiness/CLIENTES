<?php

namespace Database\Seeders;

use App\Models\ClassGroup;
use App\Models\ClassSessionLog;
use App\Models\Course;
use App\Models\CurriculumLesson;
use App\Models\CurriculumModule;
use App\Models\CurriculumTemplate;
use App\Models\Enrollment;
use App\Models\Handout;
use App\Models\Setting;
use App\Models\StudentLesson;
use App\Models\StudentNeed;
use App\Models\User;
use App\Services\BrazilianHolidaysService;
use App\Services\ScheduleGeneratorService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $holidaysService = app(BrazilianHolidaysService::class);
        $scheduler = app(ScheduleGeneratorService::class);

        // 1. School Institutional & SEO Settings
        $defaultSettings = [
            'school_name' => 'Flow Up • CNI Centro de Formação Profissional',
            'school_short_name' => 'Flow Up • CNI',
            'school_tagline' => 'Formação tecnológica prática em Lógica de Programação, Python com Banco de Dados e Robótica com Arduino — 1 aula semanal de 1h30, cronograma automático com feriados e acompanhamento completo para pais.',
            'phone' => '(34) 3210-4500',
            'whatsapp' => '(34) 99810-4500',
            'email' => 'contato@flowupcni.com.br',
            'address' => 'Av. Floriano Peixoto, 1250 — Centro • Atendimento Seg a Sáb',
            'seo_title' => 'Flow Up • CNI — Lógica de Programação, Python + SQL e Robótica com Arduino',
            'seo_description' => 'Cursos presenciais anuais (42 aulas de 1h30) de Lógica de Programação em Python, Introdução à Programação com Banco de Dados e Robótica com Arduino na Flow Up CNI.',
            'seo_keywords' => 'Flow Up, CNI, lógica de programação, curso de Python, banco de dados SQLite, robótica com Arduino, escola de tecnologia',
        ];

        foreach ($defaultSettings as $k => $v) {
            Setting::setValue($k, $v);
        }

        // 2. Brazilian National Holidays (2025–2028)
        foreach ([2025, 2026, 2027, 2028] as $year) {
            $holidaysService->seedYear($year);
        }

        // 3. Users (Admin, Professor Victor Breno, Guardians, Students)
        $admin = User::create([
            'name' => 'Coordenação Flow Up CNI',
            'email' => 'admin@flowupcni.com.br',
            'password' => Hash::make('admin123'),
            'role' => User::ROLE_ADMIN,
            'phone' => '(34) 3210-4500',
            'is_active' => true,
        ]);

        $profVictor = User::create([
            'name' => 'Victor Breno',
            'email' => 'victor.breno@flowupcni.com.br',
            'password' => Hash::make('prof123'),
            'role' => User::ROLE_TEACHER,
            'phone' => '(34) 99123-4411',
            'notes' => 'Professor titular das trilhas de Lógica de Programação, Python + Banco de Dados e Robótica com Arduino.',
            'is_active' => true,
        ]);

        $paiRoberto = User::create([
            'name' => 'Roberto Ferreira',
            'email' => 'roberto.pai@flowupcni.com.br',
            'password' => Hash::make('pais123'),
            'role' => User::ROLE_GUARDIAN,
            'phone' => '(34) 99800-1122',
            'is_active' => true,
        ]);

        $maeFernanda = User::create([
            'name' => 'Fernanda Souza',
            'email' => 'fernanda.mae@flowupcni.com.br',
            'password' => Hash::make('pais123'),
            'role' => User::ROLE_GUARDIAN,
            'phone' => '(34) 99700-3344',
            'is_active' => true,
        ]);

        $lucas = User::create([
            'name' => 'Lucas Ferreira',
            'email' => 'lucas.aluno@flowupcni.com.br',
            'password' => Hash::make('aluno123'),
            'role' => User::ROLE_STUDENT,
            'phone' => '(34) 99800-5566',
            'birth_date' => '2010-05-14',
            'is_active' => true,
        ]);

        $sofia = User::create([
            'name' => 'Sofia Ferreira',
            'email' => 'sofia.aluno@flowupcni.com.br',
            'password' => Hash::make('aluno123'),
            'role' => User::ROLE_STUDENT,
            'phone' => '(34) 99800-7788',
            'birth_date' => '2009-08-22',
            'is_active' => true,
        ]);

        $pedro = User::create([
            'name' => 'Pedro Henrique Souza',
            'email' => 'pedro.aluno@flowupcni.com.br',
            'password' => Hash::make('aluno123'),
            'role' => User::ROLE_STUDENT,
            'phone' => '(34) 99700-9900',
            'birth_date' => '2009-11-03',
            'is_active' => true,
        ]);

        $ana = User::create([
            'name' => 'Ana Beatriz Lima',
            'email' => 'ana.aluno@flowupcni.com.br',
            'password' => Hash::make('aluno123'),
            'role' => User::ROLE_STUDENT,
            'phone' => '(34) 99612-3456',
            'birth_date' => '2008-03-19',
            'is_active' => true,
        ]);

        $gabriel = User::create([
            'name' => 'Gabriel Martins',
            'email' => 'gabriel.aluno@flowupcni.com.br',
            'password' => Hash::make('aluno123'),
            'role' => User::ROLE_STUDENT,
            'phone' => '(34) 99543-2211',
            'birth_date' => '2010-02-10',
            'is_active' => true,
        ]);

        $mariana = User::create([
            'name' => 'Mariana Costa',
            'email' => 'mariana.aluna@flowupcni.com.br',
            'password' => Hash::make('aluno123'),
            'role' => User::ROLE_STUDENT,
            'phone' => '(34) 99411-7788',
            'birth_date' => '2008-09-27',
            'is_active' => true,
        ]);

        $paiRoberto->students()->attach([
            $lucas->id => ['relationship' => 'Pai'],
            $sofia->id => ['relationship' => 'Pai'],
        ]);
        $maeFernanda->students()->attach([
            $pedro->id => ['relationship' => 'Mãe'],
        ]);

        // 4. Real Curriculum Templates extracted from the 3 Uploaded PDFs (42 lessons each = 126 exact lessons!)
        $tplLogica = $this->createLogicaProgramacaoTemplate();
        $tplIntroPythonBd = $this->createIntroducaoProgramacaoPythonBdTemplate();
        $tplRobotica = $this->createRoboticaArduinoTemplate();

        // 5. Three Complete Courses matching the 3 Real PDFs
        $courseLogica = Course::create([
            'name' => 'Lógica de Programação com Python',
            'slug' => 'logica-de-programacao-com-python',
            'short_description' => 'Curso anual (42 encontros de 1h30 · 63h) com método PRIMM e projetos práticos a cada módulo: do zero até um sistema completo em Python.',
            'description' => 'Formação anual em Lógica de Programação com Python 3 para estudantes do Ensino Médio e recém-formados. Em 6 módulos progressivos, o aluno domina variáveis, condicionais, laços de repetição, listas, dicionários, funções, arquivos JSON e entrega um projeto integrador completo no Demo Day.',
            'duration_months' => 12,
            'duration_label' => '1 ano (42 aulas · 63h)',
            'lesson_duration_minutes' => 90,
            'lessons_per_week' => 1,
            'curriculum_template_id' => $tplLogica->id,
            'accent_color' => 'amber',
            'featured_on_home' => true,
            'is_active' => true,
            'seo_title' => 'Curso de Lógica de Programação com Python (42 Aulas) — Flow Up • CNI',
            'seo_description' => 'Aprenda Lógica de Programação com Python do zero em 42 aulas presenciais de 1h30, método PRIMM, projetos práticos e certificado na Flow Up CNI.',
        ]);

        $courseIntroPythonBd = Course::create([
            'name' => 'Introdução à Programação com Python e Banco de Dados',
            'slug' => 'introducao-a-programacao-python-banco-de-dados',
            'short_description' => 'Etapa 2 (pós-lógica): 42 aulas práticas de 1h30 com POO, Git/GitHub, SQL/SQLite, segurança contra SQL Injection, APIs REST e telas gráficas.',
            'description' => 'Segundo passo da trilha tecnológica (63 horas-relógio). O aluno evolui de scripts de terminal para engenharia de software aplicada: Programação Orientada a Objetos, modelagem relacional SQLite, CRUD completo, autenticação com hash SHA-256, consumo de APIs REST e interfaces gráficas desktop.',
            'duration_months' => 12,
            'duration_label' => '1 ano (42 aulas · 63h)',
            'lesson_duration_minutes' => 90,
            'lessons_per_week' => 1,
            'curriculum_template_id' => $tplIntroPythonBd->id,
            'accent_color' => 'teal',
            'featured_on_home' => true,
            'is_active' => true,
            'seo_title' => 'Curso de Introdução à Programação com Python e Banco de Dados — Flow Up • CNI',
            'seo_description' => 'Construa sistemas completos com Python POO, banco de dados SQL/SQLite, APIs REST e interface gráfica em 42 aulas presenciais de 1h30.',
        ]);

        $courseRobotica = Course::create([
            'name' => 'Robótica Educacional com Arduino',
            'slug' => 'robotica-educacional-com-arduino',
            'short_description' => 'Trilha Maker anual (42 aulas de 1h30 · 63h): eletrônica, sensores, Arduino C/C++ e duas montagens reais — Carrinho Autônomo 2WD e Braço Robótico.',
            'description' => 'Curso prático em bancada com Arduino UNO, protoboard, sensores analógicos e ópticos (LDR, NTC, TCRT5000, Ultrassônico HC-SR04), motores DC com Ponte H L298N, Wi-Fi ESP-01 e duas grandes montagens mecatrônicas: Carrinho Autônomo 2WD e Braço Robótico com Garra Mecânica MDF de 4 servos.',
            'duration_months' => 12,
            'duration_label' => '1 ano (42 aulas · 63h)',
            'lesson_duration_minutes' => 90,
            'lessons_per_week' => 1,
            'curriculum_template_id' => $tplRobotica->id,
            'accent_color' => 'coral',
            'featured_on_home' => true,
            'is_active' => true,
            'seo_title' => 'Curso de Robótica Educacional com Arduino (42 Aulas) — Flow Up • CNI',
            'seo_description' => 'Aprenda eletrônica, sensores e programação embarcada em Arduino construindo um Carrinho Autônomo e um Braço Robótico na Flow Up CNI.',
        ]);

        // 6. Attach the 3 REAL Uploaded PDF Handouts strictly isolated per course!
        $this->attachRealPdfHandout(
            course: $courseLogica,
            module: null,
            sourceFile: 'apostila-logica-programacao-python.pdf',
            title: 'Apostila Oficial — Lógica de Programação com Python (42 Aulas · 63h)',
            description: 'Planejamento pedagógico anual completo com método PRIMM, 6 módulos, 42 aulas detalhadas e guia para famílias.',
            uploaderId: $admin->id
        );

        $this->attachRealPdfHandout(
            course: $courseIntroPythonBd,
            module: null,
            sourceFile: 'apostila-introducao-programacao-python-bd.pdf',
            title: 'Apostila Oficial — Introdução à Programação com Python e Banco de Dados (42 Aulas · 63h)',
            description: 'Material completo da Etapa 2: Python intermediário, Git/GitHub, POO, SQLite/SQL, APIs REST, CustomTkinter e Projeto Full-Stack.',
            uploaderId: $admin->id
        );

        $this->attachRealPdfHandout(
            course: $courseRobotica,
            module: null,
            sourceFile: 'apostila-robotica-arduino.pdf',
            title: 'Apostila Oficial — Robótica Educacional com Arduino (42 Aulas · 63h)',
            description: 'Manual completo de bancada: eletrônica básica, esquemáticos dos sensores, códigos-base C++ e montagens do Carrinho 2WD e Braço Robótico.',
            uploaderId: $admin->id
        );

        // 7. Class Groups taught by Professor Victor Breno
        $turmaLogicaSeg = ClassGroup::create([
            'course_id' => $courseLogica->id,
            'teacher_id' => $profVictor->id,
            'name' => 'LOG-SEG-14H • Lógica Python (Seg 14h)',
            'day_of_week' => 1,
            'start_time' => '14:00',
            'duration_minutes' => 90,
            'room' => 'Lab Tech 01',
            'max_students' => 16,
            'current_sequence_number' => 7,
            'is_active' => true,
        ]);

        $turmaLogicaSab = ClassGroup::create([
            'course_id' => $courseLogica->id,
            'teacher_id' => $profVictor->id,
            'name' => 'LOG-SAB-09H • Lógica Python (Sáb 09h)',
            'day_of_week' => 6,
            'start_time' => '09:00',
            'duration_minutes' => 90,
            'room' => 'Lab Tech 01',
            'max_students' => 16,
            'current_sequence_number' => 10,
            'is_active' => true,
        ]);

        $turmaPythonBdQua = ClassGroup::create([
            'course_id' => $courseIntroPythonBd->id,
            'teacher_id' => $profVictor->id,
            'name' => 'PYBD-QUA-16H • Python + BD (Qua 16h)',
            'day_of_week' => 3,
            'start_time' => '16:00',
            'duration_minutes' => 90,
            'room' => 'Lab Tech 02',
            'max_students' => 16,
            'current_sequence_number' => 6,
            'is_active' => true,
        ]);

        $turmaRoboticaSex = ClassGroup::create([
            'course_id' => $courseRobotica->id,
            'teacher_id' => $profVictor->id,
            'name' => 'ROB-SEX-14H • Robótica Arduino (Sex 14h)',
            'day_of_week' => 5,
            'start_time' => '14:00',
            'duration_minutes' => 90,
            'room' => 'Lab Maker / Bancada',
            'max_students' => 14,
            'current_sequence_number' => 6,
            'is_active' => true,
        ]);

        // 8. Enrollments with Automatic Holiday-Aware Schedule Generation
        $sevenWeeksAgoMon = now()->subWeeks(7)->startOfWeek(Carbon::MONDAY);
        $sixWeeksAgoWed = now()->subWeeks(6)->startOfWeek(Carbon::MONDAY)->addDays(2);
        $sixWeeksAgoFri = now()->subWeeks(6)->startOfWeek(Carbon::MONDAY)->addDays(4);

        // Turma Lógica de Programação (Seg 14h): Lucas, Pedro e Gabriel
        $enrLucasLogica = $this->enrollStudent($scheduler, $lucas, $courseLogica, $turmaLogicaSeg, $sevenWeeksAgoMon);
        $enrPedroLogica = $this->enrollStudent($scheduler, $pedro, $courseLogica, $turmaLogicaSeg, $sevenWeeksAgoMon);
        $enrGabrielLogica = $this->enrollStudent($scheduler, $gabriel, $courseLogica, $turmaLogicaSeg, $sevenWeeksAgoMon);

        // Turma Python + Banco de Dados (Qua 16h): Sofia e Ana Beatriz
        $enrSofiaPythonBd = $this->enrollStudent($scheduler, $sofia, $courseIntroPythonBd, $turmaPythonBdQua, $sixWeeksAgoWed);
        $enrAnaPythonBd = $this->enrollStudent($scheduler, $ana, $courseIntroPythonBd, $turmaPythonBdQua, $sixWeeksAgoWed);

        // Turma Robótica com Arduino (Sex 14h): Lucas (faz 2 cursos!), Mariana e Pedro
        $enrLucasRobotica = $this->enrollStudent($scheduler, $lucas, $courseRobotica, $turmaRoboticaSex, $sixWeeksAgoFri);
        $enrMarianaRobotica = $this->enrollStudent($scheduler, $mariana, $courseRobotica, $turmaRoboticaSex, $sixWeeksAgoFri);

        // 9. Attendance Patterns (Green, Red, Makeup Scheduled, Makeup Completed)
        $this->seedAttendancePattern($enrLucasLogica, $profVictor->id, [
            1 => 'present',
            2 => 'present',
            3 => 'makeup_completed',
            4 => 'present',
            5 => 'absent',
            6 => 'present',
        ]);
        $this->seedAttendancePattern($enrPedroLogica, $profVictor->id, [
            1 => 'present',
            2 => 'absent',
            3 => 'present',
            4 => 'makeup_scheduled',
            5 => 'present',
            6 => 'present',
        ]);
        $this->seedAttendancePattern($enrGabrielLogica, $profVictor->id, [
            1 => 'present',
            2 => 'present',
            3 => 'present',
            4 => 'present',
            5 => 'present',
            6 => 'present',
        ]);

        $this->seedAttendancePattern($enrSofiaPythonBd, $profVictor->id, [
            1 => 'present',
            2 => 'present',
            3 => 'present',
            4 => 'present',
            5 => 'present',
        ]);
        $this->seedAttendancePattern($enrAnaPythonBd, $profVictor->id, [
            1 => 'present',
            2 => 'present',
            3 => 'absent',
            4 => 'present',
            5 => 'makeup_completed',
        ]);

        $this->seedAttendancePattern($enrLucasRobotica, $profVictor->id, [
            1 => 'present',
            2 => 'present',
            3 => 'present',
            4 => 'absent',
            5 => 'present',
        ]);
        $this->seedAttendancePattern($enrMarianaRobotica, $profVictor->id, [
            1 => 'present',
            2 => 'present',
            3 => 'present',
            4 => 'present',
            5 => 'present',
        ]);

        // 10. Pre-filled Teacher Class Diary entries by Prof. Victor Breno!
        $this->seedClassDiary($turmaLogicaSeg, $profVictor->id, [
            1 => [
                'taught' => 'Apresentamos o conceito de algoritmo com exemplos do dia a dia, instalamos o VS Code + Python 3 em todas as máquinas e cada aluno escreveu seus primeiros programas usando print() e comentários.',
                'homework' => 'Criar um cartão de apresentação pessoal no Python com 5 linhas usando print().',
                'obs' => 'Turma muito animada na primeira aula!',
            ],
            2 => [
                'taught' => 'Trabalhamos variáveis int, float, str e bool com prática guiada (método PRIMM). Os alunos testaram type() e corrigiram erros propositais de nomenclatura.',
                'homework' => 'Rever as regras de snake_case da apostila.',
                'obs' => 'Pedro faltou; preparar revisão rápida de tipos antes da Aula 04.',
            ],
            3 => [
                'taught' => 'Prática intensa de input(), conversão int()/float() e formatação moderna com f-strings. Todos construíram um cadastro interativo de usuário no terminal.',
                'homework' => 'Desafio extra: calculadora de idade em meses e dias.',
                'obs' => 'Lucas fez a reposição desta aula na sexta-feira e acompanhou 100%.',
            ],
            4 => [
                'taught' => 'Operadores aritméticos completos (+, -, *, /, //, %, **) e ordem de precedência. Resolvemos juntos exercícios de cálculo de desconto e troco usando // e %.',
                'homework' => 'Terminar os 3 desafios de porcentagem no caderno.',
                'obs' => null,
            ],
            5 => [
                'taught' => 'Desenhamos fluxogramas no quadro e executamos teste de mesa passo a passo rastreando o valor das variáveis antes de codificar.',
                'homework' => 'Trazer o fluxograma do simulador de notas.',
                'obs' => 'Lucas faltou neste encontro — agendar reposição antes do projeto do Módulo 1.',
            ],
            6 => [
                'taught' => 'Tabela-verdade prática com operadores relacionais (==, !=, >=, <=) e lógicos (and, or, not). Testamos validações de nota e frequência escolar.',
                'homework' => 'Estudar os operadores para o Projeto Prático da Aula 08.',
                'obs' => 'Excelente evolução da turma na interpretação lógica.',
            ],
        ]);

        $this->seedClassDiary($turmaPythonBdQua, $profVictor->id, [
            1 => [
                'taught' => 'Nivelamento de listas/dicionários, organização profissional de pastas e criação do primeiro ambiente virtual (venv) no terminal.',
                'homework' => 'Criar pasta do portfólio anual no computador.',
                'obs' => 'Sofia e Ana dominaram rápido o terminal.',
            ],
            2 => [
                'taught' => 'Uso do pip, geração de requirements.txt e exercícios práticos manipulando datas com datetime e arquivos com pathlib.',
                'homework' => 'Testar o script de listagem de pastas em casa.',
                'obs' => null,
            ],
            3 => [
                'taught' => 'Inicializamos repositórios Git (git init, add, commit) e publicamos o primeiro projeto no GitHub pessoal de cada aluno.',
                'homework' => 'Personalizar o README do perfil no GitHub.',
                'obs' => 'Ana faltou — precisa configurar o GitHub na reposição.',
            ],
            4 => [
                'taught' => 'Funções lambda, map, filter e leitura/escrita de arquivos .csv compatíveis com Excel.',
                'homework' => 'Importar uma planilha CSV de notas e calcular a média.',
                'obs' => null,
            ],
            5 => [
                'taught' => 'Criação de exceções personalizadas com raise e gravação de histórico de execução com o módulo logging.',
                'homework' => 'Preparar ideias para o Processador de Planilhas CSV da Aula 06.',
                'obs' => 'Ótimo ritmo para entrar em POO na semana que vem.',
            ],
        ]);

        $this->seedClassDiary($turmaRoboticaSex, $profVictor->id, [
            1 => [
                'taught' => 'Apresentação da placa Arduino UNO, segurança elétrica em bancada (CC vs CA, tensão e corrente) e primeiro upload do código Blink fazendo o LED integrado piscar.',
                'homework' => 'Ler a tabela de grandezas elétricas na página 3 da apostila.',
                'obs' => 'Todos conferiram polaridade corretamente antes de ligar o USB.',
            ],
            2 => [
                'taught' => 'Montagem na protoboard sem solda, leitura do código de cores dos resistores (330Ω, 1kΩ, 10kΩ), Lei de Ohm e ligação de LEDs respeitando ânodo e cátodo.',
                'homework' => 'Praticar identificação de resistores de 4 faixas.',
                'obs' => 'Nenhum componente danificado; excelente disciplina de bancada.',
            ],
            3 => [
                'taught' => 'Construção do Semáforo Inteligente com 3 LEDs (vermelho, amarelo e verde) usando pinMode, digitalWrite e temporização com delay.',
                'homework' => 'Pensar em como adicionar o sinal de pedestre.',
                'obs' => null,
            ],
            4 => [
                'taught' => 'Entradas digitais com botão físico (Push-Button), resistor pull-down de 10kΩ e acionamento condicional via digitalRead().',
                'homework' => 'Revisar a diferença entre entrada e saída digital.',
                'obs' => 'Lucas faltou; reforçar montagem do pull-down na reposição.',
            ],
            5 => [
                'taught' => 'Estudo de Diodos Retificadores 1N4007 (proteção contra inversão de polaridade) e testes práticos de carga/descarga com capacitores eletrolíticos e cerâmicos.',
                'homework' => 'Revisar polaridade de capacitores para a aula de Display 7 Segmentos.',
                'obs' => 'Bancadas organizadas ao final da aula.',
            ],
        ]);

        // 11. Pedagogical Needs recorded by Prof. Victor Breno (visible to Admin & Parents!)
        $lucasLogica5 = $enrLucasLogica->lessons()->where('sequence_number', 5)->first();
        if ($lucasLogica5) {
            $lucasLogica5->update([
                'student_need_flag' => true,
                'student_need_level' => 'medium',
                'student_need_details' => 'Faltou na Aula #05 (Fluxogramas e Teste de Mesa). Recomendo reposição prática antes do projeto do Módulo 1.',
            ]);

            StudentNeed::create([
                'enrollment_id' => $enrLucasLogica->id,
                'student_id' => $lucas->id,
                'student_lesson_id' => $lucasLogica5->id,
                'teacher_id' => $profVictor->id,
                'topic' => 'Fluxogramas e Teste de Mesa (Aula #05)',
                'severity' => StudentNeed::SEVERITY_ATTENTION,
                'description' => 'Lucas perdeu a aula de Fluxogramas e Teste de Mesa e precisa praticar o rastreamento manual de variáveis para não ter dificuldade no Módulo 2 (Condicionais).',
                'recommendation' => 'Agendar aula de reposição de 45 min no Lab Tech 01 e revisar a página 3 da Apostila de Lógica de Programação.',
                'status' => StudentNeed::STATUS_OPEN,
                'visible_to_guardian' => true,
            ]);
        }

        $pedroLogica4 = $enrPedroLogica->lessons()->where('sequence_number', 4)->first();
        if ($pedroLogica4) {
            $pedroLogica4->update([
                'student_need_flag' => true,
                'student_need_level' => 'high',
                'student_need_details' => 'Precisa reforçar divisão inteira (//), módulo (%) e precedência de parênteses.',
            ]);

            StudentNeed::create([
                'enrollment_id' => $enrPedroLogica->id,
                'student_id' => $pedro->id,
                'student_lesson_id' => $pedroLogica4->id,
                'teacher_id' => $profVictor->id,
                'topic' => 'Operadores Aritméticos e Precedência (// e %)',
                'severity' => StudentNeed::SEVERITY_URGENT,
                'description' => 'Pedro confundiu divisão inteira (//) com resto da divisão (%) nos exercícios práticos.',
                'recommendation' => 'Fazer a reposição já agendada e praticar os 5 exercícios guiados de operadores matemáticos.',
                'status' => StudentNeed::STATUS_IN_PROGRESS,
                'visible_to_guardian' => true,
            ]);
        }
    }

    protected function enrollStudent(
        ScheduleGeneratorService $scheduler,
        User $student,
        Course $course,
        ClassGroup $classGroup,
        Carbon $startDate
    ): Enrollment {
        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'class_group_id' => $classGroup->id,
            'curriculum_template_id' => $course->curriculum_template_id,
            'start_date' => $startDate->toDateString(),
            'day_of_week' => $classGroup->day_of_week,
            'start_time' => $classGroup->start_time,
            'lessons_per_week' => 1,
            'current_sequence_offset' => 1,
            'status' => Enrollment::STATUS_ACTIVE,
        ]);

        $scheduler->generateFullSchedule($enrollment, 1, $startDate);

        return $enrollment;
    }

    protected function seedClassDiary(ClassGroup $classGroup, int $teacherId, array $entries): void
    {
        $enrollmentIds = $classGroup->activeEnrollments()->pluck('id');

        foreach ($entries as $seq => $info) {
            $sampleLesson = StudentLesson::query()
                ->whereIn('enrollment_id', $enrollmentIds)
                ->where('sequence_number', $seq)
                ->first();

            ClassSessionLog::create([
                'class_group_id' => $classGroup->id,
                'teacher_id' => $teacherId,
                'sequence_number' => $seq,
                'session_date' => $sampleLesson?->scheduled_date?->toDateString() ?? now()->subWeeks(max(1, 7 - $seq))->toDateString(),
                'planned_title' => $sampleLesson?->lesson_title ?? "Aula {$seq}",
                'taught_content' => $info['taught'],
                'homework_notes' => $info['homework'] ?? null,
                'observations' => $info['obs'] ?? null,
            ]);

            StudentLesson::query()
                ->whereIn('enrollment_id', $enrollmentIds)
                ->where('sequence_number', $seq)
                ->update(['taught_content' => $info['taught']]);
        }
    }

    protected function seedAttendancePattern(Enrollment $enrollment, int $teacherId, array $map): void
    {
        foreach ($map as $seq => $status) {
            $lesson = $enrollment->lessons()->where('sequence_number', $seq)->first();
            if (! $lesson) {
                continue;
            }

            $extra = [
                'attendance_status' => $status,
                'attendance_marked_at' => now()->subDays(max(1, 10 - $seq)),
                'attendance_marked_by' => $teacherId,
                'is_locked_history' => true,
            ];

            if ($status === StudentLesson::STATUS_MAKEUP_COMPLETED) {
                $extra['makeup_date'] = $lesson->scheduled_date->copy()->addDays(4)->toDateString();
                $extra['makeup_time'] = '16:00';
                $extra['makeup_notes'] = 'Reposição concluída com Prof. Victor Breno no laboratório.';
            } elseif ($status === StudentLesson::STATUS_MAKEUP_SCHEDULED) {
                $extra['makeup_date'] = now()->addDays(3)->toDateString();
                $extra['makeup_time'] = '15:30';
                $extra['makeup_notes'] = 'Reposição agendada com Prof. Victor Breno.';
            } elseif ($status === StudentLesson::STATUS_PRESENT) {
                $extra['teacher_notes'] = 'Ótima participação nas atividades práticas da aula.';
            }

            $lesson->update($extra);
        }
    }

    protected function attachRealPdfHandout(
        Course $course,
        ?CurriculumModule $module,
        string $sourceFile,
        string $title,
        string $description,
        int $uploaderId
    ): void {
        $assetPath = database_path("seeders/assets/{$sourceFile}");
        $relativePath = "handouts/course_{$course->id}/{$sourceFile}";

        if (File::exists($assetPath)) {
            $bytes = File::get($assetPath);
            Storage::disk('public')->put($relativePath, $bytes);
            $size = strlen($bytes);
        } else {
            $fallback = "%PDF-1.4\n%Fallback\n%%EOF";
            Storage::disk('public')->put($relativePath, $fallback);
            $size = strlen($fallback);
        }

        Handout::create([
            'course_id' => $course->id,
            'curriculum_module_id' => $module?->id,
            'title' => $title,
            'description' => $description,
            'file_path' => $relativePath,
            'original_filename' => $sourceFile,
            'file_size' => $size,
            'mime_type' => 'application/pdf',
            'order_index' => ($course->handouts()->max('order_index') ?? 0) + 1,
            'uploaded_by' => $uploaderId,
        ]);
    }

    /**
     * Exact 42 lessons / 6 modules from "Apostila de Lógica de Programação com Python".
     */
    protected function createLogicaProgramacaoTemplate(): CurriculumTemplate
    {
        $tpl = CurriculumTemplate::create([
            'name' => 'Grade Oficial — Lógica de Programação com Python (42 Aulas)',
            'code' => 'LOG-PY-42',
            'description' => 'Matriz modular anual de entrada contínua (42 encontros semanais de 1h30 · 63 horas-relógio) baseada no método PRIMM + PBL.',
            'duration_months' => 12,
            'lessons_per_week' => 1,
            'lesson_duration_minutes' => 90,
            'is_active' => true,
        ]);

        $modulesData = [
            [
                'title' => 'Módulo 1 — Fundamentos do Pensamento Computacional e Python Básico (8 aulas)',
                'color' => '#0F2537',
                'lessons' => [
                    ['Algoritmos e Ambiente Python', 'Decomposição de problemas, pensamento sequencial, instalação/uso do VS Code ou Thonny, função print() e comentários (#).'],
                    ['Variáveis e Tipos Primitivos', 'Alocação em memória, tipagem dinâmica, int, float, str, bool, boas práticas de nomenclatura (PEP 8 / snake_case) e função type().'],
                    ['Entrada de Dados e Conversão de Tipos', 'Função input(), type casting (int(), float(), str()), concatenação e interpolação moderna com f-strings (f"...").'],
                    ['Operadores Aritméticos e Precedência', 'Soma (+), subtração (-), multiplicação (*), divisão real (/), divisão inteira (//), módulo (%) e potência (**).'],
                    ['Fluxogramas e Teste de Mesa', 'Representação gráfica de algoritmos (início/fim, entrada, processamento, saída) e rastreamento manual de estado de variáveis.'],
                    ['Operadores Relacionais e Lógicos', 'Comparações (==, !=, >, <, >=, <=) e álgebra booleana aplicada (and, or, not) com tabela-verdade prática.'],
                    ['Bibliotecas Matemáticas Nativas', 'Importação de módulos (import math, random), arredondamentos (round, ceil, floor) e geração de números pseudoaleatórios.'],
                    ['Projeto Prático do Módulo 1 (Fechamento)', 'Desenvolvimento de um Simulador Financeiro / Conversor de Medidas com entrada validada e relatório formatado.'],
                ],
            ],
            [
                'title' => 'Módulo 2 — Estruturas Condicionais e Tomada de Decisão (7 aulas)',
                'color' => '#FFC727',
                'lessons' => [
                    ['Condicional Simples e Composta', 'Sintaxe if e else, importância da indentação obrigatória (4 espaços) em Python e blocos de execução.'],
                    ['Condicionais Encadeadas', 'Uso de elif para múltiplas faixas de decisão mutuamente exclusivas e otimização da ordem dos testes lógicos.'],
                    ['Condicionais Aninhadas e Combinações Lógicas', 'Estruturas if dentro de if versus refatoração limpa com operadores compostos (and / or).'],
                    ['Validação Defensiva de Entradas', 'Prevenção de falhas por dados inválidos usando métodos de string (.isdigit(), .strip(), .lower()) e tratamento básico de fluxo.'],
                    ['Operador Ternário e Boas Práticas de Legibilidade', 'Expressões condicionais em uma linha (a if cond else b) e critérios de clareza de código (Clean Code introdutório).'],
                    ['Laboratório de Lógica Condicional', 'Resolução de problemas estilo Olimpíada Brasileira de Informática (OBI — Nível Júnior/1) focados em decisão.'],
                    ['Projeto Prático do Módulo 2 (Fechamento)', 'Construção de um Jogo de RPG Textual Interativo ou Sistema de Triagem de Suporte com múltiplos finais.'],
                ],
            ],
            [
                'title' => 'Módulo 3 — Estruturas de Repetição e Automação de Tarefas (8 aulas)',
                'color' => '#00BFA6',
                'lessons' => [
                    ['Laço Condicional while', 'Repetição controlada por condição lógica, variáveis de controle, prevenção de loops infinitos e menus interativos persistentes.'],
                    ['Contadores e Acumuladores', 'Padrões clássicos de algoritmos iterativos (cont += 1, soma += valor), cálculo de médias dinâmicas e bandeiras (flags).'],
                    ['Laço Contado for e Função range()', 'Iteração determinística com início, fim e passo (range(start, stop, step)) e comparação prática entre for e while.'],
                    ['Controle de Fluxo em Laços', 'Instruções break (interrupção imediata), continue (salto de iteração) e cláusula else em loops Python.'],
                    ['Laços Aninhados', 'Iterações em duas dimensões (linhas e colunas), geração de padrões visuais no terminal e simulações temporais (relógio/cronômetro).'],
                    ['Algoritmos Clássicos de Iteração', 'Busca de maior e menor valor, verificação de números primos, sequência de Fibonacci e fatorial iterativo.'],
                    ['Revisão Intermediária e Batalha de Algoritmos', 'Dinâmica em equipes resolvendo 5 desafios integrando variáveis, condicionais e laços de repetição.'],
                    ['Projeto Prático do Módulo 3 (Fechamento)', 'Desenvolvimento do Jogo "Adivinhe o Número" com níveis de dificuldade, placar de tentativas e estatísticas.'],
                ],
            ],
            [
                'title' => 'Módulo 4 — Estruturas de Dados e Coleções em Python (8 aulas)',
                'color' => '#FF4D6D',
                'lessons' => [
                    ['Manipulação Avançada de Strings', 'Indexação, fatiamento (slicing [inicio:fim:passo]), imutabilidade e métodos essenciais (split, join, replace, find).'],
                    ['Listas (list) — Criação e Acesso', 'Coleções ordenadas e mutáveis, índices positivos e negativos, len(), in e travessia com for item in lista.'],
                    ['Métodos de Manipulação de Listas', 'Inserção (append, insert), remoção (pop, remove), ordenação (sort, sorted) e cópia segura (.copy()).'],
                    ['Listas Compostas (Matrizes Bidimensionais)', 'Listas dentro de listas, acesso por linha e coluna (matriz[i][j]) e cadastro tabular em memória.'],
                    ['Tuplas (tuple) e Conjuntos (set)', 'Imutabilidade de dados constantes, desempacotamento (unpacking) e eliminação de duplicatas com conjuntos matemáticos.'],
                    ['Dicionários (dict) — Estrutura Chave-Valor', 'Modelagem de registros reais, acesso seguro com .get(), métodos .keys(), .values() e .items().'],
                    ['Listas de Dicionários e Compreensão de Listas', 'Integração de coleções complexas (padrão JSON) e introdução intuitiva a List Comprehensions.'],
                    ['Projeto Prático do Módulo 4 (Fechamento)', 'Construção de um Sistema de Agenda de Contatos ou Controle de Estoque em memória (operações CRUD).'],
                ],
            ],
            [
                'title' => 'Módulo 5 — Modularização, Funções e Persistência em Arquivos (6 aulas)',
                'color' => '#6366F1',
                'lessons' => [
                    ['Funções (def) e Decomposição Modular', 'Princípio DRY (Don\'t Repeat Yourself), definição de procedimentos, parâmetros posicionais e argumentos padrão.'],
                    ['Retorno de Valores e Escopo de Variáveis', 'Instrução return, diferença entre imprimir na tela e retornar dado, escopo local versus global e docstrings.'],
                    ['Tratamento de Exceções (try / except)', 'Captura elegante de erros em tempo de execução (ValueError, ZeroDivisionError) com blocos else e finally.'],
                    ['Organização em Módulos Próprios e Pacotes', 'Separação de responsabilidades entre arquivo principal (main.py) e bibliotecas auxiliares criadas pelo aluno.'],
                    ['Persistência de Dados em Arquivos (.txt e .json)', 'Gerenciador de contexto with open(), modos de leitura/escrita e salvamento permanente em formato JSON.'],
                    ['Projeto Prático do Módulo 5 (Fechamento)', 'Gerenciador de Tarefas ou Diário de Estudos com salvamento automático em arquivo JSON e menus modularizados.'],
                ],
            ],
            [
                'title' => 'Módulo 6 — Fechamento do Ciclo: Projeto Integrador e Portfólio (5 aulas)',
                'color' => '#059669',
                'lessons' => [
                    ['Ideação e Engenharia de Requisitos', 'Escolha do tema do Projeto Final (ex.: Controle Financeiro Jovem, Simulador de Vestibular ou Quiz Educativo), definição de escopo e fluxograma geral.'],
                    ['Sprint 1 — Arquitetura de Dados e Núcleo Lógico', 'Implementação das estruturas de dados, funções principais e regras de negócio com acompanhamento individual do docente.'],
                    ['Sprint 2 — Interface de Terminal, Validações e Persistência', 'Integração de menus amigáveis, tratamento de exceções e gravação em arquivo JSON.'],
                    ['Testes Cruzados (Peer Review) e Documentação', 'Troca de sistemas entre colegas para detecção de falhas e redação do guia de uso (README.md).'],
                    ['Demo Day — Fechamento do Ciclo Anual', 'Apresentação técnica de 5 minutos por aluno, avaliação por rubrica de competências e entrega dos certificados.'],
                ],
            ],
        ];

        $this->populateTemplate($tpl, $modulesData);

        return $tpl->fresh('modules.lessons');
    }

    /**
     * Exact 42 lessons / 6 modules from "Apostila de Introdução à Programação com Python e Banco de Dados".
     */
    protected function createIntroducaoProgramacaoPythonBdTemplate(): CurriculumTemplate
    {
        $tpl = CurriculumTemplate::create([
            'name' => 'Grade Oficial — Introdução à Programação com Python e Banco de Dados (42 Aulas)',
            'code' => 'PY-BD-42',
            'description' => 'Etapa 2 (pós-lógica): 42 encontros de 1h30 (63h) cobrindo Python intermediário, Git/GitHub, POO, SQLite/SQL, APIs REST e Interfaces Gráficas.',
            'duration_months' => 12,
            'lessons_per_week' => 1,
            'lesson_duration_minutes' => 90,
            'is_active' => true,
        ]);

        $modulesData = [
            [
                'title' => 'Módulo 1 — Python Intermediário e Ferramentas Profissionais (6 aulas)',
                'color' => '#0F766E',
                'lessons' => [
                    ['Nivelamento e Ambiente Profissional', 'Revisão rápida de coleções e funções, estruturação de pastas de projeto, terminal e criação de ambientes virtuais (venv).'],
                    ['Gerenciamento de Pacotes e Bibliotecas Externas', 'Uso do pip, arquivo requirements.txt e exploração de bibliotecas úteis (datetime, pathlib).'],
                    ['Controle de Versão com Git e GitHub', 'Inicialização de repositório (git init), ciclos de add, commit e publicação de portfólio remoto.'],
                    ['Funções Avançadas e Manipulação de Dados', 'Argumentos *args e **kwargs, funções lambda, map, filter e processamento de arquivos .csv.'],
                    ['Exceções Personalizadas e Logs de Execução', 'Criação de classes de erro próprias (raise) e registro de eventos do sistema com o módulo logging.'],
                    ['Projeto Prático do Módulo 1 (Fechamento)', 'Processador e Relatório Automatizado de Planilhas CSV (ex.: análise de notas ou vendas) versionado no GitHub.'],
                ],
            ],
            [
                'title' => 'Módulo 2 — Programação Orientada a Objetos (POO) em Python (8 aulas)',
                'color' => '#0F2537',
                'lessons' => [
                    ['Paradigma Orientado a Objetos — Classes e Instâncias', 'Abstração do mundo real, definição de class, método construtor __init__ e referência self.'],
                    ['Atributos e Métodos de Comportamento', 'Diferença entre atributos de instância e de classe, criação de ações (métodos) e interação entre múltiplos objetos.'],
                    ['Encapsulamento e Propriedades (@property)', 'Proteção de estado interno (_atributo), validação em getters e setters pythônicos.'],
                    ['Associação e Composição entre Objetos', 'Relacionamento "tem-um" (ex.: um Pedido contém uma lista de Objetos ItemPedido) e modelagem de domínio.'],
                    ['Herança e Reaproveitamento de Código', 'Superclasses e subclasses, uso de super() e especialização de comportamentos sem duplicação.'],
                    ['Polimorfismo e Métodos Especiais (Dunder Methods)', 'Sobrescrita de métodos, __str__, __repr__, __len__ e comparações entre objetos.'],
                    ['Arquitetura em Camadas (Model-Service-View)', 'Separação entre regras de negócio (classes de domínio) e interface de interação com o usuário.'],
                    ['Projeto Prático do Módulo 2 (Fechamento)', 'Sistema Bancário ou de Locação de Veículos Orientado a Objetos com regras de negócio encapsuladas.'],
                ],
            ],
            [
                'title' => 'Módulo 3 — Fundamentos de Banco de Dados Relacionais e SQL (8 aulas)',
                'color' => '#FFC727',
                'lessons' => [
                    ['Introdução a Bancos de Dados e SQLite', 'Por que arquivos de texto não escalam, conceitos de SGBD, tabelas, registros, colunas e uso do DB Browser for SQLite.'],
                    ['Modelagem de Dados e Chaves Primárias', 'Entidades, atributos, tipos de dados SQL (INTEGER, TEXT, REAL), PRIMARY KEY e AUTOINCREMENT.'],
                    ['Comandos DDL — Criando e Alterando Estruturas', 'Linguagem de Definição de Dados com CREATE TABLE, restrições (NOT NULL, UNIQUE, DEFAULT) e ALTER TABLE.'],
                    ['Comandos DML — Inserindo e Consultando Dados', 'Gravação com INSERT INTO e consultas básicas com SELECT, WHERE, operadores lógicos e ORDER BY.'],
                    ['Atualização e Exclusão Segura de Registros', 'Uso criterioso de UPDATE e DELETE com cláusula WHERE obrigatória e transações (BEGIN / ROLLBACK).'],
                    ['Funções de Agregação e Agrupamento', 'Relatórios analíticos com COUNT, SUM, AVG, MIN, MAX, GROUP BY e HAVING.'],
                    ['Relacionamentos e Chaves Estrangeiras (FOREIGN KEY)', 'Cardinalidade 1:N, integridade referencial e consultas cruzadas com INNER JOIN e LEFT JOIN.'],
                    ['Projeto Prático do Módulo 3 (Fechamento)', 'Modelagem e povoamento completo de um Banco de Dados de Biblioteca ou Streaming com 4 tabelas relacionadas.'],
                ],
            ],
            [
                'title' => 'Módulo 4 — Integração Python + Banco de Dados na Prática (8 aulas)',
                'color' => '#00BFA6',
                'lessons' => [
                    ['Conectando Python ao SQLite (sqlite3)', 'Módulo nativo sqlite3, objetos Connection e Cursor, execução de scripts SQL e commit().'],
                    ['Segurança Contra SQL Injection e Consultas Parametrizadas', 'Uso obrigatório de placeholders (? e :nome) e prevenção de vulnerabilidades críticas.'],
                    ['Implementando CRUD Completo — Create e Read', 'Cadastro de novos registros via Python e recuperação de resultados com fetchone() e fetchall().'],
                    ['Implementando CRUD Completo — Update e Delete', 'Fluxo completo de busca por ID, confirmação de operação, atualização e exclusão sincronizada com o banco.'],
                    ['Padrão DAO (Data Access Object) / Repositório', 'Unindo POO + SQLite — classes dedicadas para salvar e reconstruir objetos Python a partir de tabelas SQL.'],
                    ['Consultas Relacionais e Relatórios no Python', 'Executando JOIN via Python e exportando consultas do banco para relatórios formatados.'],
                    ['Autenticação Básica e Hash de Senhas', 'Armazenamento seguro de credenciais utilizando hashlib (SHA-256) e controle de login no banco.'],
                    ['Projeto Prático do Módulo 4 (Fechamento)', 'Sistema de Gestão de Vendas ou Clínica Médica integrando POO, Login Seguro e Banco de Dados SQLite.'],
                ],
            ],
            [
                'title' => 'Módulo 5 — Conectividade (APIs) e Interfaces Gráficas Visuais (7 aulas)',
                'color' => '#FF4D6D',
                'lessons' => [
                    ['Introdução à Web, Protocolo HTTP e Formato JSON', 'Como sistemas se comunicam na internet, requisições GET/POST e conversão entre JSON e dicionários Python.'],
                    ['Consumo de APIs REST com requests', 'Integração com APIs públicas reais (ex.: ViaCEP para consulta automática de endereços, cotação de moedas ou clima).'],
                    ['Salvando Dados de APIs no Banco de Dados', 'Pipeline completo de extração de dados da internet, tratamento em Python e gravação em tabelas SQLite.'],
                    ['Interfaces Gráficas Desktop — Parte 1 (CustomTkinter / Tkinter)', 'Saindo da tela preta do terminal — janelas, rótulos, botões, campos de texto e eventos.'],
                    ['Interfaces Gráficas Desktop — Parte 2 (Formulários e Tabelas)', 'Layouts organizados, caixas de diálogo (messagebox) e exibição de registros em grade visual.'],
                    ['Conectando a Interface Gráfica ao Banco de Dados', 'Integração total entre os botões da tela visual, as classes de negócio e o banco SQLite.'],
                    ['Projeto Prático do Módulo 5 (Fechamento)', 'Aplicativo Desktop com Interface Gráfica para Cadastro de Clientes com busca automática de endereço via API ViaCEP e banco SQLite.'],
                ],
            ],
            [
                'title' => 'Módulo 6 — Fechamento do Ciclo: Projeto Integrador Full-Stack Python (5 aulas)',
                'color' => '#0284C7',
                'lessons' => [
                    ['Planejamento Arquitetural do Projeto Final', 'Definição do sistema (ex.: Gestão de Loja, Controle Acadêmico ou Finanças Pessoais), diagrama de tabelas SQL e protótipo de telas.'],
                    ['Sprint 1 — Banco de Dados e Camada de Modelos (POO)', 'Criação do script de banco SQLite, classes de domínio e camada de persistência com mentoria docente.'],
                    ['Sprint 2 — Interface Gráfica e Integração de Funcionalidades', 'Desenvolvimento das telas visuais, conexão com o CRUD no banco e integração opcional com API externa.'],
                    ['Homologação, Testes e Publicação no GitHub', 'Bateria de testes de usabilidade entre colegas, correção de falhas e documentação técnica no repositório GitHub.'],
                    ['Demo Day — Banca de Apresentação e Fechamento', 'Demonstração ao vivo do sistema funcionando com banco de dados (6 min por aluno), feedback técnico e certificação.'],
                ],
            ],
        ];

        $this->populateTemplate($tpl, $modulesData);

        return $tpl->fresh('modules.lessons');
    }

    /**
     * Exact 42 lessons / 6 modules from "Apostila Anual de Robótica com Arduino".
     */
    protected function createRoboticaArduinoTemplate(): CurriculumTemplate
    {
        $tpl = CurriculumTemplate::create([
            'name' => 'Grade Oficial — Robótica Educacional com Arduino (42 Aulas)',
            'code' => 'ROB-ARD-42',
            'description' => 'Trilha Maker anual (42 encontros de 1h30 · 63h): Eletrônica básica, sensores, atuadores PWM, Ponte H L298N e 2 grandes montagens (Carrinho 2WD + Braço Robótico MDF).',
            'duration_months' => 12,
            'lessons_per_week' => 1,
            'lesson_duration_minutes' => 90,
            'is_active' => true,
        ]);

        $modulesData = [
            [
                'title' => 'Módulo 1 — Eletrônica Básica, Prototipagem e Sinais Digitais (7 aulas)',
                'color' => '#0F2537',
                'lessons' => [
                    ['Plataforma Arduino UNO e Grandezas Elétricas', 'Corrente contínua (CC) vs. alternada (CA), tensão (V), corrente (A), potência (P = V × I), estrutura setup() / loop() e Blink.'],
                    ['Protoboard, Resistores e LEDs', 'Matriz de contatos, Lei de Ohm (V = R × I), leitura do código de cores (330Ω, 1kΩ, 10kΩ), polaridade do LED (ânodo/cátodo) e limitação de corrente.'],
                    ['Semáforo Inteligente e Saídas Digitais', 'Controle de múltiplos pinos digitais (pinMode, digitalWrite, delay) com LEDs vermelho, amarelo e verde.'],
                    ['Entradas Digitais com Chave Táctil (Push-Button)', 'Leitura de nível lógico alto/baixo (digitalRead), resistor de pull-down e acionamento condicional de LED.'],
                    ['Diodos Retificadores (1N4007) e Capacitores', 'Condução unidirecional do diodo 1N4007 (queda de ~0,7V), armazenamento de carga e polaridade de capacitores eletrolíticos (10µF/100µF) vs. cerâmicos (10nF/100nF).'],
                    ['Display de 7 Segmentos (Anodo/Cátodo Comum)', 'Mapeamento dos segmentos A–G e DP, limitação de corrente e contador digital de 0 a 9 com a biblioteca sevenSegment.h.'],
                    ['Mini-Projeto Módulo 1 (Fechamento)', 'Dado Eletrônico Digital ou Semáforo com Botão de Pedestre integrando display de 7 segmentos, LEDs e push-button.'],
                ],
            ],
            [
                'title' => 'Módulo 2 — Estudo Sistemático dos Sensores Analógicos e Ópticos (7 aulas)',
                'color' => '#00BFA6',
                'lessons' => [
                    ['Conversor Analógico-Digital (ADC 10-bit) e Potenciômetro 10kΩ', 'Leitura via analogRead(A0) (0 a 1023), resolução de 4,88 mV e cálculo de tensão V = leitura × (5.0 / 1024) no Monitor Serial.'],
                    ['Divisores de Tensão e Conversão de Níveis Lógicos (5V → 3,3V)', 'Associação série de resistores (Vout = Vin · Z2 / (Z1 + Z2)) para proteger sensores de 3,3V.'],
                    ['Sensor de Luminosidade (Fotoresistor LDR GL5528)', 'Variação ôhmica pela luz (10–20kΩ iluminado até 1MΩ no escuro), montagem em divisor com resistor 10kΩ e poste de luz automático.'],
                    ['Sensor de Temperatura (Termistor NTC 10kΩ)', 'Diferença entre NTC e PTC, curva não-linear e implementação da Equação de Steinhart-Hart em C++ para leitura em °C e Kelvin.'],
                    ['Sensor Óptico Reflexivo Infravermelho (TCRT5000)', 'Emissor IR + fototransistor (alcance ~25mm), polarização com resistores de 330Ω e 10kΩ e detecção de linha/objeto por reflexão.'],
                    ['Fusão de Sensores e Calibração em Bancada', 'Leitura simultânea de LDR + NTC + TCRT5000 com filtragem por média móvel e Plotter Serial da Arduino IDE.'],
                    ['Mini-Projeto Módulo 2 (Fechamento)', 'Estação Ambiental e Alarme Óptico integrando sensores LDR, NTC e TCRT5000 com sinalização visual por LEDs.'],
                ],
            ],
            [
                'title' => 'Módulo 3 — Sensor Ultrassônico, Sinalização Sonora e Atuadores PWM (5 aulas)',
                'color' => '#FFC727',
                'lessons' => [
                    ['Sensor Ultrassônico HC-SR04 (Princípio Sonar)', 'Ondas mecânicas de 40 kHz, pulso de disparo Trigger (10µs), leitura de duração com pulseIn(Echo, HIGH) e cálculo de distância (v = 340 m/s).'],
                    ['Trena Eletrônica e Sensor de Ré Automotivo', 'Integração do HC-SR04 com Buzzer Ativo 5V e LEDs escalonados por faixas de distância (verde, amarelo, vermelho).'],
                    ['Modulação por Largura de Pulso (PWM)', 'Saídas PWM do Arduino (~D3, ~D5, ~D6, ~D9, ~D10, ~D11), ciclo de trabalho (duty cycle 0–255) com analogWrite() e controle de brilho/potência.'],
                    ['Micro Servo Motor 9g TowerPro SG90', 'Funcionamento em malha fechada, pulsos PWM de 0,5 ms a 2,5 ms (0° a 180°), pinagem (marrom GND, vermelho 5V, laranja sinal) e biblioteca Servo.h.'],
                    ['Mini-Projeto Módulo 3 (Fechamento)', 'Cancela Automática Inteligente ou Radar Ultrassônico acoplando o sensor HC-SR04 sobre o Micro Servo SG90.'],
                ],
            ],
            [
                'title' => 'Módulo 4 — Motores CC, Ponte H L298N e Conectividade Wi-Fi (5 aulas)',
                'color' => '#6366F1',
                'lessons' => [
                    ['Motores DC (3V–6V) com Caixa de Redução 1:48 e Ponte H L298N', 'Por que não ligar motores direto no Arduino, topologia das 4 chaves da Ponte H, inversão de polaridade e pinos IN1..IN4 / ENA/ENB.'],
                    ['Gestão de Energia e Jumpers da L298N', 'Regulador interno 78M05 (Vlogic), quando manter ou remover o jumper regulador (5V USB vs. 6V pilhas com diodo 1N4007 vs. 7V–20V) e obrigatoriedade do GND comum.'],
                    ['Programação Orientada a Objetos em C++ (Classe DCMotor)', 'Encapsulamento dos métodos Pinout(), Speed(), Forward(), Backward() e Stop().'],
                    ['Telemetria e Conectividade Sem Fio (Módulo Wi-Fi ESP8266 ESP-01)', 'Arquitetura do Kit Robô Wi-Fi, conversor abaixador Buck Mini 360 ajustado em 3,3V e comunicação serial UNO ↔ ESP-01.'],
                    ['Bancada de Tração e Testes de Bancada', 'Ensaio completo dos dois motores DC na Ponte H com variação de velocidade PWM (0–255) antes da fixação mecânica no chassi.'],
                ],
            ],
            [
                'title' => 'Módulo 5 — Montagem 1: Carrinho Autônomo 2WD com Sensor Ultrassônico (9 aulas)',
                'color' => '#EA580C',
                'lessons' => [
                    ['Montagem Mecânica 1A — Preparação dos Motores e Chassi 2WD', 'Preparação dos terminais dos 2 motores DC com caixa de redução 1:48, remoção da película protetora do chassi acrílico e fixação dos suportes em T e rodas de 68mm.'],
                    ['Montagem Mecânica 1B — Roda Boba e Arquitetura de Alimentação Dupla', 'Instalação da roda universal com extensores dourados, suporte de 4 pilhas AA (6V para motores) com chave gangorra On/Off e bateria 9V dedicada para o Arduino UNO.'],
                    ['Montagem Elétrica 1C — Fixação da Ponte H L298N e Arduino UNO', 'Parafusamento da L298N no chassi, conexão dos bornes MOTOR 1 e MOTOR 2, interligação obrigatória do GND comum e fiação dos pinos D5, D6, D10, D11.'],
                    ['Calibração Cinemática e Manobras Básicas', 'Upload do sketch de teste do chassi 2 rodas, ajuste fino de velocidade PWM entre motor esquerdo/direito para trajetória retilínea, curvas e giro no próprio eixo.'],
                    ['Integração do Sensor Ultrassônico HC-SR04 Frontal no Chassi', 'Fixação do HC-SR04 na dianteira do carrinho, ligação nos pinos digitais D2 (Trigger) e D3 (Echo) e testes de leitura em movimento.'],
                    ['Algoritmo de Navegação Autônoma e Desvio de Obstáculos', 'Programação da máquina de estados: leitura contínua de distância → se distância < 25 cm, frear (Stop), recuar, girar e retomar percurso.'],
                    ['Aprimoramentos do Carrinho (Faróis LDR, Buzina e Modo Wi-Fi)', 'Inclusão de faróis automáticos com LDR/LEDs, alerta sonoro de ré com Buzzer e demonstração opcional do joystick web via ESP-01 (192.168.4.1).'],
                    ['Ajustes Finais, Revisão de Torque e Treino de Percurso', 'Otimização do tempo de reação do sonar, reaperto mecânico dos parafusos do chassi e ensaio cronometrado na pista de testes.'],
                    ['Desafio Prático 1 (Fechamento do Carrinho Autônomo)', 'Circuito de obstáculos em sala — avaliação de autonomia, precisão de desvio sem colisão e estabilidade mecânica.'],
                ],
            ],
            [
                'title' => 'Módulo 6 — Montagem 2: Braço Robótico com Garra Mecânica MDF (9 aulas)',
                'color' => '#C8102E',
                'lessons' => [
                    ['Montagem Mecânica 2A — Centralização dos 4 Servos SG90 e Base Giratória', 'Calibração prévia dos 4 Micro Servos SG90 em 90° via código antes de parafusar os braços (cruzetas), montagem da base em MDF 3mm e eixo de rotação.'],
                    ['Montagem Mecânica 2B — Braço Principal (Altura e Profundidade)', 'Montagem das hastes paralelas e articulações laterais em MDF 3mm, calibrando o torque dos parafusos (folga exata para deslizamento sem atrito excessivo).'],
                    ['Montagem Mecânica 2C — Garra Mecânica Engrenada (60mm)', 'Montagem das engrenagens e pinças da garra de 60mm, acoplamento do 4º servo motor e teste mecânico de abertura e fechamento suave.'],
                    ['Montagem Elétrica 2D — Alimentação Externa 5V (1A) e Mesa de 4 Potenciômetros', 'Ligação dos 4 servos nos pinos PWM (D5 Base, D6 Garra, D9 Altura, D10 Profundidade) com fonte externa 5V >= 1A e 4 potenciômetros em A0..A3.'],
                    ['Programação Cinemática em Tempo Real (map e Limites Seguros)', 'Implementação do código multieixo (map(analogRead(pot), 0, 1023, minAng, maxAng)) restringindo ângulos para evitar travamento mecânico da garra e hastes.'],
                    ['Automação Industrial (Modo Pick-and-Place Programado)', 'Programação de sequências autônomas repetitivas (abrir garra → avançar → abaixar → fechar garra → levantar → girar base → depositar objeto) com movimento suavizado por laços for.'],
                    ['Integração Final Sensor + Garra Mecânica', 'Acoplamento do Sensor Ultrassônico HC-SR04 ou Infravermelho TCRT5000 na base da esteira para acionar a garra automaticamente quando uma peça chega à posição de coleta.'],
                    ['Revisão Geral, Manutenção Preventiva e Ensaio de Demonstração', 'Inspeção de cabos, calibração final dos pontos de coleta/entrega e organização do roteiro de apresentação técnica.'],
                    ['Mostra Maker & Encerramento Anual', 'Demonstração ao vivo da Garra Mecânica (tarefas de Pick-and-Place) e do Carrinho Autônomo para pais e responsáveis, com entrega dos certificados.'],
                ],
            ],
        ];

        $this->populateTemplate($tpl, $modulesData);

        return $tpl->fresh('modules.lessons');
    }

    protected function populateTemplate(CurriculumTemplate $tpl, array $modulesData): void
    {
        $seq = 1;
        foreach ($modulesData as $idx => $mod) {
            $module = CurriculumModule::create([
                'curriculum_template_id' => $tpl->id,
                'order_index' => $idx + 1,
                'title' => $mod['title'],
                'color' => $mod['color'],
            ]);

            foreach ($mod['lessons'] as $lessonPair) {
                CurriculumLesson::create([
                    'curriculum_template_id' => $tpl->id,
                    'curriculum_module_id' => $module->id,
                    'sequence_number' => $seq++,
                    'title' => $lessonPair[0],
                    'content' => $lessonPair[1],
                    'duration_minutes' => 90,
                ]);
            }
        }
    }
}
