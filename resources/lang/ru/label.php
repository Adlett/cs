<?php
return [
    'profile_type_enrollee' => 'Абитуриент',
    'profile_type_employee' => 'Университет',
    'user' => [
        'iin' => 'ИИН',
        'country_id' => 'Гражданство',
        'birth_date' => 'Дата рождения',
        'education_level_id' => 'Уровень образования',
        'first_name' => 'Имя',
        'last_name' => 'Фамилия',
        'email' => 'E-mail',
        'phone' => 'Телефон',
        'password' => 'Пароль',
        'profile_type' => 'Тип пользователя',
        'university_id' => 'Университет',
        'father_name' => 'Отчество',
        'balance' => [
            'operation_types' => [
                'payment' => 'Оплата',
                'replenishment' => 'Пополнение',
                'return' => 'Возврат',
            ],
            'return' => [
                'message' => 'Причина возврата',
                'payment_id' => 'Транзакция',
            ]
        ]
    ],

    'block_id' => 'Блок',
    'content' => 'Описание',
    'save_succeed' => 'Успешно сохранено',
    'store_succeed' => 'Успешно сохранено',
    'delete_succeed' => 'Успешно удалено',
    'update_succeed' => 'Успешно отредактировано',
    'error' => [
        'internal_error' => 'Внутренняя ошибка',
        'not_allowed' => 'Заявка на рассмотрении либо анкета не полностью заполнена'
    ],

    'anketa' => [
        'university_id' => 'Университет',
        'locale_id' => 'Языковое отделение',
        'education_program_id' => 'Образовательная программа',
        'degree' => 'Степень',

        //Форма 1
        'first_name_kk' => 'Имя (KZ)',
        'first_name_ru' => 'Имя (RU)',
        'first_name_en' => 'Имя (EN)',
        'last_name_kk' => 'Фамилия (KZ)',
        'last_name_ru' => 'Фамилия (RU)',
        'last_name_en' => 'Фамилия (EN)',
        'gender_id' => 'Пол',
        'marital_status_id' => 'Семейное положение',
        'phone_number' => 'Мобильный телефон',
        'video_communication_type_id' => 'Способ для видеосвязи',


        //Форма 3
        'payment_form_id' => 'Форма оплаты',
        'payer_type_id' => 'Плательщик',
        'education_form_id' => 'Форма обучения',


        //Форма 4
        'document_type' => 'Вид документа',
        'document_number' => 'Номер документа',
        'issued_date' => 'Дата выдачи',
        'issued_by' => 'Кем выдано',
        'status' => 'Статус',


        //Форма 5
        'additional_document_id' => 'Документ',

        //Форма 6
        'country_id' => 'Страна',
        'region_id' => 'Регион',
        'street' => 'Микрорайон, улица, проспект и т.д.',
        'house' => 'Дом',


        //Форма 7
        'type' => 'Родитель',
        'email' => 'Электронная почта',
        'work_place' => 'Место работы',
        'position' => 'Должность',


        //Форма 8
        'education_document_type_id' => 'Документ об образовании',
        'education_type_id' => 'Тип образования',
        'education_institution_type_id' => 'Вид образовательного учреждения (ОУ)',
        'document_series_and_number' => 'Серия и номер документа',
        'ou_name' => 'Наименование ОУ',
        'ou_country_id' => 'Адрес ОУ/Страна',
        'education_language_id' => 'Язык обучения',
        'gpa_average_score' => 'Средний балл GPA',
        'start_year' => 'Год поступления',
        'end_year' => 'Год окончания',


        //Форма 9
        'full_name' => 'Имя, Фамилия',
        'contact_phone_number' => 'Контактный телефон',
        'contact_email' => 'Контактная электронная почта',


        //Форма 12
        'language_id' => 'Язык',
        'degree_id' => 'Уровень',
    ],

    'admission' => [
        'status_new' => 'На рассмотрении',
        'status_rejected' => 'Отклонен',
        'status_withdrawn' => 'Отозван',
        'status_approved' => 'Принят',
        'faculty_id' => 'Группа образовательных программ',
    ],
    'name' => 'Наименование',
    'title' => 'Заголовок',
    'description' => 'Описание',
    'cipher' => 'Шифр',
    'first_subject_id' => 'Первый профильный предмет',
    'second_subject_id' => 'Второй профильный предмет',
    'avatar_id' => 'Аватар',
    'video_link' => 'Видео',
    'speciality_id' => 'Специальность',
    'faculty_id' => 'Факультет',
    'education_period_id' => 'Срок обучения',
    'price' => 'Стоимость обучения',
    'degree_id' => 'Степень',
    'doc_type_identity_card' => 'Удостоверение личности',
    'doc_type_passport' => 'Паспорт',
    'doc_type_residence' => 'Вид на жительство',
    'gender_male' => 'Мужской',
    'gender_female' => 'Женский',

    'university' => [

    ],
    'forgot_password' => [
        'email_sent' => 'Вам на почту высланы дальнейшее руководство по сбросу пароля',
        'error' => 'Возникла ошибка',
    ],
    'reset_password' => [
        'success' => 'Пароль успешно изменен',
        'error' => 'Возникла ошибка',
    ],
];
