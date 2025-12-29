<?php

class Permissions_model
{

    const MODIRIATE_SAZMAN = "modiriate_sazman";

    const MODIRIATE_SAZMAN_DERAKHTE_MODIRIATE_SAZMAN = "modiriate_sazman.derakhte_modiriate_sazman";
    const MODIRIATE_SAZMAN_DERAKHTE_MODIRIATE_SAZMAN_NEW = "modiriate_sazman.derakhte_modiriate_sazman.new";
    const MODIRIATE_SAZMAN_DERAKHTE_MODIRIATE_SAZMAN_edit = "modiriate_sazman.derakhte_modiriate_sazman.edit";
    const MODIRIATE_SAZMAN_DERAKHTE_MODIRIATE_SAZMAN_delete = "modiriate_sazman.derakhte_modiriate_sazman.delete";
    const MODIRIATE_SAZMAN_DERAKHTE_MODIRIATE_SAZMAN_move = "modiriate_sazman.derakhte_modiriate_sazman.move";

    const MODIRIATE_SAZMAN_TARAFHAYE_TEJARI = "modiriate_sazman.tarafhaye_tejari";
    const MODIRIATE_SAZMAN_TARAFHAYE_TEJARI_ASHKHAS = "modiriate_sazman.tarafhaye_tejari.ashkhas";
    const MODIRIATE_SAZMAN_TARAFHAYE_TEJARI_ASHKHAS_VIEW = "modiriate_sazman.tarafhaye_tejari.ashkhas.view";
    const MODIRIATE_SAZMAN_TARAFHAYE_TEJARI_ASHKHAS_NEW = "modiriate_sazman.tarafhaye_tejari.ashkhas.new";
    const MODIRIATE_SAZMAN_TARAFHAYE_TEJARI_ASHKHAS_EDIT = "modiriate_sazman.tarafhaye_tejari.ashkhas.edit";
    const MODIRIATE_SAZMAN_TARAFHAYE_TEJARI_ASHKHAS_DELETE = "modiriate_sazman.tarafhaye_tejari.ashkhas.delete";

    const MODIRIATE_SAZMAN_TARAFHAYE_TEJARI_MODIRIATE_FARZANDAN = "modiriate_sazman.tarafhaye_tejari.modiriate_farzandan";
    const MODIRIATE_SAZMAN_TARAFHAYE_TEJARI_MODIRIATE_FARZANDAN_NEW = "modiriate_sazman.tarafhaye_tejari.modiriate_farzandan.new";
    const MODIRIATE_SAZMAN_TARAFHAYE_TEJARI_MODIRIATE_FARZANDAN_DELETE = "modiriate_sazman.tarafhaye_tejari.modiriate_farzandan.delete";


    const MODIRIATE_SAZMAN_TARAFHAYE_TEJARI_ASHKHAS_DUPLICATED = "modiriate_sazman.tarafhaye_tejari.ashkhas.duplicated";

    const MODIRIATE_SAZMAN_MODIRIATE_KARBARAN = "modiriate_sazman.modiriate_karbaran";
    const MODIRIATE_SAZMAN_MODIRIATE_KARBARAN_KARBARAN = "modiriate_sazman.modiriate_karbaran.karbaran";
    const MODIRIATE_SAZMAN_MODIRIATE_KARBARAN_KARBARAN_new = "modiriate_sazman.modiriate_karbaran.karbaran.new";
    const MODIRIATE_SAZMAN_MODIRIATE_KARBARAN_KARBARAN_edit = "modiriate_sazman.modiriate_karbaran.karbaran.edit";
    const MODIRIATE_SAZMAN_MODIRIATE_KARBARAN_KARBARAN_delete = "modiriate_sazman.modiriate_karbaran.karbaran.delete";

    const MODIRIATE_SAZMAN_MODIRIATE_KARBARAN_GURUHHAYE_KARBAR = "modiriate_sazman.modiriate_karbaran.guruhhaye_karbar";
    const MODIRIATE_SAZMAN_MODIRIATE_KARBARAN_GURUHHAYE_KARBAR_new = "modiriate_sazman.modiriate_karbaran.guruhhaye_karbar.new";
    const MODIRIATE_SAZMAN_MODIRIATE_KARBARAN_GURUHHAYE_KARBAR_edit = "modiriate_sazman.modiriate_karbaran.guruhhaye_karbar.edit";
    const MODIRIATE_SAZMAN_MODIRIATE_KARBARAN_GURUHHAYE_KARBAR_delete = "modiriate_sazman.modiriate_karbaran.guruhhaye_karbar.delete";

    const MODIRIATE_SAZMAN_MODIRIATE_KARBARAN_DASTRASI = "modiriate_sazman.modiriate_karbaran.dastrasi";
    const MODIRIATE_SAZMAN_MODIRIATE_KARBARAN_DASTRASI_EDIT = "modiriate_sazman.modiriate_karbaran.dastrasi.edit";

    const MODIRIATE_SAZMAN_ETTELAATE_PAYE = "modiriate_sazman.ettelaate_paye";
    const MODIRIATE_SAZMAN_ETTELAATE_PAYE_SHOMAYE_GOZARI = "modiriate_sazman.ettelaate_paye.shomaye_gozari";
    const MODIRIATE_SAZMAN_ETTELAATE_PAYE_SHOMAYE_GOZARI_NEW = "modiriate_sazman.ettelaate_paye.shomaye_gozari.new";
    const MODIRIATE_SAZMAN_ETTELAATE_PAYE_SHOMAYE_GOZARI_EDIT = "modiriate_sazman.ettelaate_paye.shomaye_gozari.edit";
    const MODIRIATE_SAZMAN_ETTELAATE_PAYE_SHOMAYE_GOZARI_DELETE = "modiriate_sazman.ettelaate_paye.shomaye_gozari.delete";

    const MANABEE_ENSANI = "manabee_ensani";

    const MANABEE_ENSANI_DERAKHTE_MANABEE_ENSANI = "manabee_ensani.derakhte_manabee_ensani";
    const MANABEE_ENSANI_DERAKHTE_MANABEE_ENSANI_NEW = "manabee_ensani.derakhte_manabee_ensani.new";
    const MANABEE_ENSANI_DERAKHTE_MANABEE_ENSANI_EDIT = "manabee_ensani.derakhte_manabee_ensani.edit";
    const MANABEE_ENSANI_DERAKHTE_MANABEE_ENSANI_DELETE = "manabee_ensani.derakhte_manabee_ensani.delete";
    const MANABEE_ENSANI_DERAKHTE_MANABEE_ENSANI_MOVE = "manabee_ensani.derakhte_manabee_ensani.move";

    const MANABEE_ENSANI_KARGOZINI = "manabee_ensani.kargozini";
    const MANABEE_ENSANI_KARGOZINI_AHKAME_KARGOZINI = "manabee_ensani.kargozini.ahkame_kargozini";
    const MANABEE_ENSANI_KARGOZINI_AHKAME_KARGOZINI_VIEW = "manabee_ensani.kargozini.ahkame_kargozini.view";
    const MANABEE_ENSANI_KARGOZINI_AHKAME_KARGOZINI_NEW = "manabee_ensani.kargozini.ahkame_kargozini.new";
    const MANABEE_ENSANI_KARGOZINI_AHKAME_KARGOZINI_EDIT = "manabee_ensani.kargozini.ahkame_kargozini.edit";
    const MANABEE_ENSANI_KARGOZINI_AHKAME_KARGOZINI_DELETE = "manabee_ensani.kargozini.ahkame_kargozini.delete";
    const MANABEE_ENSANI_KARGOZINI_AHKAME_KARGOZINI_CONFIRM = "manabee_ensani.kargozini.ahkame_kargozini.confirm";

    const MANABEE_ENSANI_KARGOZINI_AHKAME_KARGOZINI_TERMINATE = "manabee_ensani.kargozini.ahkame_kargozini.terminate";

    const AUTOMATION = "automation";

    const AUTOMATION_CORRESPONDENCE = "automation.correspondence";
    const AUTOMATION_CORRESPONDENCE_CARTABLE = "automation.correspondence.cartable";
    const AUTOMATION_CORRESPONDENCE_SEND_LETTER_PERMISSION = "automation.correspondence.send_letter_permission";
    const AUTOMATION_CORRESPONDENCE_REFERENCE_REASON = "automation.correspondence.reference_reason";
    const AUTOMATION_CORRESPONDENCE_SEND_EXPORT_REQUEST = "automation.correspondence.send_export_request";

    const AUTOMATION_MAILROOM = "automation.mailroom";
    const AUTOMATION_MAILROOM_IMPORT = "automation.mailroom.import";
    const AUTOMATION_MAILROOM_EXPORT = "automation.mailroom.export";
    const AUTOMATION_MAILROOM_EXPORT_REQUEST = "automation.mailroom.export_request";
    const AUTOMATION_MAILROOM_MANAGEMENT = "automation.mailroom.management";
    const AUTOMATION_MAILROOM_PERMISSIONS = "automation.mailroom.permissions";
    const AUTOMATION_MAILROOM_PRINT_PATTERNS = "automation.mailroom.print_patterns";

    const AUTOMATION_CONFIG = "automation.config";


    const MODIRIATE_SYSTEM = "modiriate_system";

    const MANABEE_ENSANI_PERSONEL = "manabee_ensani.personel";

    const MANABEE_ENSANI_PERSONEL_MODIRIATE_PERSONEL = "manabee_ensani.personel.modiriate_personel";
    const MANABEE_ENSANI_PERSONEL_MODIRIATE_PERSONEL_VIEW = "manabee_ensani.personel.modiriate_personel.view";
    const MANABEE_ENSANI_PERSONEL_MODIRIATE_PERSONEL_ADD = "manabee_ensani.personel.modiriate_personel.add";
    const MANABEE_ENSANI_PERSONEL_MODIRIATE_PERSONEL_EDIT = "manabee_ensani.personel.modiriate_personel.edit";
    const MANABEE_ENSANI_PERSONEL_MODIRIATE_PERSONEL_DELETE = "manabee_ensani.personel.modiriate_personel.delete";

    const MANABEE_ENSANI_DARKHASTE_HAMKARI = "manabee_ensani.darkhaste_hamkari";
    const MANABEE_ENSANI_DARKHASTE_HAMKARI_VIEW = "manabee_ensani.darkhaste_hamkari.view";
    const MANABEE_ENSANI_DARKHASTE_HAMKARI_NEW = "manabee_ensani.darkhaste_hamkari.new";
    const MANABEE_ENSANI_DARKHASTE_HAMKARI_EDIT = "manabee_ensani.darkhaste_hamkari.edit";
    const MANABEE_ENSANI_DARKHASTE_HAMKARI_DELETE = "manabee_ensani.darkhaste_hamkari.delete";
    const MANABEE_ENSANI_DARKHASTE_HAMKARI_MANAGE_EDIT = "manabee_ensani.darkhaste_hamkari.manage_edit";
    const MANABEE_ENSANI_DARKHASTE_HAMKARI_MOSAHEBE_KOMITE_JAZB = "manabee_ensani.darkhaste_hamkari.mosahebe_komite_jazb";
    const MANABEE_ENSANI_DARKHASTE_HAMKARI_MOSAHEBE_KOMITE_TAKHASOSI_VA_DEMO = "manabee_ensani.darkhaste_hamkari.mosahebe_komite_takhasosi_va_demo";
    const MANABEE_ENSANI_DARKHASTE_HAMKARI_BARASI_AVALIE = "manabee_ensani.darkhaste_hamkari.barasi_avalie";
    const MANABEE_ENSANI_DARKHASTE_HAMKARI_JALASE_KOMITE_JAZB = "manabee_ensani.darkhaste_hamkari.jalase_komite_jazb";
    const MANABEE_ENSANI_DARKHASTE_HAMKARI_JALASE_KOMITE_TAKHASOSI_VA_DEMO = "manabee_ensani.darkhaste_hamkari.jalase_komite_takhasosi_va_demo";
    const MANABEE_ENSANI_ELAME_NIYAZ = "manabee_ensani.elame_niyaz";
    const MANABEE_ENSANI_ELAME_NIYAZ_NEW = "manabee_ensani.elame_niyaz.new";
    const MANABEE_ENSANI_ELAME_NIYAZ_CONTRACT = "manabee_ensani.elame_niyaz.contract";

    const MANABEE_ENSANI_ESTEKHDAM_CONFIG = "manabee_ensani.estekhdam.config";

    const MANABEE_ENSANI_ESTEKHDAM = "manabee_ensani.estekhdam";

    const MANABEE_ENSANI_ESTEKHDAM_DALILE_NIYAZ_BE_VIRAYESH = "manabee_ensani.estekhdam.dalile_niyaz_be_virayesh";

    const AMOUZESH = "AMOUZESH";
    // const AMOUZESH_REGISTRATION = "AMOUZESH.REGISTRATION";
    // const AMOUZESH_REGISTRATION_VIEW = "amouzesh.registration.view";
    // const AMOUZESH_REGISTRATION_NEW = "amouzesh.registration.new";
    // const AMOUZESH_REGISTRATION_EDIT = "amouzesh.registration.edit";
    // const AMOUZESH_REGISTRATION_DELETE = "amouzesh.registration.delete";
    // const AMOUZESH_REGISTRATION_MOSHAVEREYE_AVALIYE = "amouzesh.registration.moshavereye_avaliye";
    // const AMOUZESH_REGISTRATION_MOSHAVEREYE_TAKMILI = "amouzesh.registration.moshavereye_takmili";
    // const AMOUZESH_REGISTRATION_TAINE_JALASE_MOSHAVEREYE_AVALIYE = "amouzesh.registration.taine_jalase_moshavereye_avaliye";
    // const AMOUZESH_REGISTRATION_TAINE_JALASE_MOSHAVEREYE_TAKMILI = "amouzesh.registration.taine_jalase_moshavereye_takmili";

    const AMOUZESH_KELAS = "amouzesh.kelas";
    const AMOUZESH_KELAS_VIEW = "amouzesh.kelas.view";
    const AMOUZESH_KELAS_NEW = "amouzesh.kelas.new";
    const AMOUZESH_KELAS_EDIT = "amouzesh.kelas.edit";
    const AMOUZESH_KELAS_DELETE = "amouzesh.kelas.delete";
    const AMOUZESH_KELAS_BANDI_DANESH_AMOUZ = "amouzesh.kelas.kelas_bandi_danesh_amouz";

    const AMOUZESH_CONTRACT_EDIT = "amouzesh.contract.edit";

    const EDUCATION_REGISTRATION = "EDUCATION.REGISTRATION"; // AMOUZESH_REGISTRATION
    const EDUCATION_REGISTRATION_NEW = "EDUCATION.REGISTRATION.NEW"; // AMOUZESH_REGISTRATION_NEW
    const EDUCATION_REGISTRATION_EDIT = "EDUCATION.REGISTRATION.EDIT"; // AMOUZESH_REGISTRATION_EDIT
    const EDUCATION_REGISTRATION_DELETE = "EDUCATION.REGISTRATION.DELETE"; // AMOUZESH_REGISTRATION_DELETE
    const EDUCATION_REGISTRATION_VIEW = "EDUCATION.REGISTRATION.VIEW"; // AMOUZESH_REGISTRATION_VIEW
    const EDUCATION_REGISTRATION_VIEW_SET_INITIAL_INTERVIEW_SESSION = "EDUCATION.REGISTRATION.VIEW.SET_INITIAL_INTERVIEW_SESSION"; // AMOUZESH_REGISTRATION_TAINE_JALASE_MOSHAVEREYE_AVALIYE
    const EDUCATION_REGISTRATION_VIEW_RUN_INITIAL_INTERVIEW_SESSION = "EDUCATION.REGISTRATION.VIEW.RUN_INITIAL_INTERVIEW_SESSION"; // AMOUZESH_REGISTRATION_MOSHAVEREYE_AVALIYE
    const EDUCATION_REGISTRATION_VIEW_SET_INTERVIEW_SESSION = "EDUCATION.REGISTRATION.VIEW.SET_INTERVIEW_SESSION"; // AMOUZESH_REGISTRATION_MOSHAVEREYE_TAKMILI
    const EDUCATION_REGISTRATION_VIEW_RUN_INTERVIEW_SESSION = "EDUCATION.REGISTRATION.VIEW.RUN_INTERVIEW_SESSION"; // AMOUZESH_REGISTRATION_MOSHAVEREYE_TAKMILI
    const EDUCATION_REGISTRATION_VIEW_ADMIN_REVIEW = "EDUCATION.REGISTRATION.VIEW.ADMIN_REVIEW";
    const EDUCATION_REGISTRATION_VIEW_CLOSE = "EDUCATION.REGISTRATION.VIEW.CLOSE";
    const EDUCATION_REGISTRATION_VIEW_SEND_SMS = "EDUCATION.REGISTRATION.VIEW.SEND_SMS";
    const EDUCATION_REGISTRATION_CONFIG = "EDUCATION.REGISTRATION.CONFIG";

    const EDUCATION_REGISTRATION_REGISTER_TIMING = "EDUCATION.REGISTRATION.REGISTER_TIMING";
    const EDUCATION_REGISTRATION_REGISTER_TIMING_VIEW = "EDUCATION.REGISTRATION.REGISTER_TIMING.VIEW";
    const EDUCATION_REGISTRATION_REGISTER_TIMING_NEW = "EDUCATION.REGISTRATION.REGISTER_TIMING.NEW";
    const EDUCATION_REGISTRATION_REGISTER_TIMING_EDIT = "EDUCATION.REGISTRATION.REGISTER_TIMING.EDIT";
    const EDUCATION_REGISTRATION_REGISTER_TIMING_DELETE = "EDUCATION.REGISTRATION.REGISTER_TIMING.DELETE";

    const EDUCATION_REGISTRATION_STUDENT_GROUP = "EDUCATION.REGISTRATION.STUDENT_GROUP";
    const EDUCATION_REGISTRATION_STUDENT_GROUP_VIEW = "EDUCATION.REGISTRATION.STUDENT_GROUP.VIEW";
    const EDUCATION_REGISTRATION_STUDENT_GROUP_NEW = "EDUCATION.REGISTRATION.STUDENT_GROUP.NEW";
    const EDUCATION_REGISTRATION_STUDENT_GROUP_EDIT = "EDUCATION.REGISTRATION.STUDENT_GROUP.EDIT";
    const EDUCATION_REGISTRATION_STUDENT_GROUP_DELETE = "EDUCATION.REGISTRATION.STUDENT_GROUP.DELETE";
    const EDUCATION_REGISTRATION_STUDENT_GROUP_ASSIGN_CLASS_SESSION = "EDUCATION.REGISTRATION.STUDENT_GROUP.ASSIGN_CLASS_SESSION";
    const EDUCATION_REGISTRATION_STUDENT_GROUP_VIEW_CALENDAR = "EDUCATION.REGISTRATION.STUDENT_GROUP.VIEW_CALENDAR";

    const EDUCATION_REGISTRATION_PRICE_LIST = "EDUCATION.REGISTRATION.PRICE_LIST";
    const EDUCATION_REGISTRATION_PRICE_LIST_VIEW = "EDUCATION.REGISTRATION.PRICE_LIST.VIEW";
    const EDUCATION_REGISTRATION_PRICE_LIST_NEW = "EDUCATION.REGISTRATION.PRICE_LIST.NEW";
    const EDUCATION_REGISTRATION_PRICE_LIST_EDIT = "EDUCATION.REGISTRATION.PRICE_LIST.EDIT";
    const EDUCATION_REGISTRATION_PRICE_LIST_DELETE = "EDUCATION.REGISTRATION.PRICE_LIST.DELETE";

    const EDUCATION_BASE = "EDUCATION.BASE";

    const EDUCATION_BASE_SALE_TAHSILI = "EDUCATION.BASE.SALE_TAHSILI";
    const EDUCATION_BASE_SALE_TAHSILI_EDIT = "EDUCATION.BASE.SALE_TAHSILI.EDIT";

    const EDUCATION_BASE_LESSON = "EDUCATION.BASE.LESSON";
    const EDUCATION_BASE_LESSON_VIEW = "EDUCATION.BASE.LESSON.VIEW";
    const EDUCATION_BASE_LESSON_NEW = "EDUCATION.BASE.LESSON.NEW";
    const EDUCATION_BASE_LESSON_EDIT = "EDUCATION.BASE.LESSON.EDIT";
    const EDUCATION_BASE_LESSON_DELETE = "EDUCATION.BASE.LESSON.DELETE";

    const EDUCATION_BASE_LESSON_PLAN = "EDUCATION.BASE.LESSON_PLAN";
    const EDUCATION_BASE_LESSON_PLAN_VIEW = "EDUCATION.BASE.LESSON_PLAN.VIEW";
    const EDUCATION_BASE_LESSON_PLAN_NEW = "EDUCATION.BASE.LESSON_PLAN.NEW";
    const EDUCATION_BASE_LESSON_PLAN_EDIT = "EDUCATION.BASE.LESSON_PLAN.EDIT";
    const EDUCATION_BASE_LESSON_PLAN_DELETE = "EDUCATION.BASE.LESSON_PLAN.DELETE";

    const EDUCATION_BASE_SERVICE_ITEM = "EDUCATION.BASE.SERVICE_ITEM";
    const EDUCATION_BASE_SERVICE_ITEM_VIEW = "EDUCATION.BASE.SERVICE_ITEM.VIEW";
    const EDUCATION_BASE_SERVICE_ITEM_NEW = "EDUCATION.BASE.SERVICE_ITEM.NEW";
    const EDUCATION_BASE_SERVICE_ITEM_EDIT = "EDUCATION.BASE.SERVICE_ITEM.EDIT";
    const EDUCATION_BASE_SERVICE_ITEM_DELETE = "EDUCATION.BASE.SERVICE_ITEM.DELETE";

    const EDUCATION_BASE_SERVICE_CATEGORY = "EDUCATION.BASE.SERVICE_CATEGORY";
    const EDUCATION_BASE_SERVICE_CATEGORY_VIEW = "EDUCATION.BASE.SERVICE_CATEGORY.VIEW";
    const EDUCATION_BASE_SERVICE_CATEGORY_NEW = "EDUCATION.BASE.SERVICE_CATEGORY.NEW";
    const EDUCATION_BASE_SERVICE_CATEGORY_EDIT = "EDUCATION.BASE.SERVICE_CATEGORY.EDIT";
    const EDUCATION_BASE_SERVICE_CATEGORY_DELETE = "EDUCATION.BASE.SERVICE_CATEGORY.DELETE";

    const EDUCATION_BASE_SERVICE = "EDUCATION.BASE.SERVICE";
    const EDUCATION_BASE_SERVICE_VIEW = "EDUCATION.BASE.SERVICE.VIEW";
    const EDUCATION_BASE_SERVICE_NEW = "EDUCATION.BASE.SERVICE.NEW";
    const EDUCATION_BASE_SERVICE_EDIT = "EDUCATION.BASE.SERVICE.EDIT";
    const EDUCATION_BASE_SERVICE_DELETE = "EDUCATION.BASE.SERVICE.DELETE";

    const EDUCATION_REGISTRATION_ELEMENTARY = "EDUCATION.REGISTRATION.ELEMENTARY";
    const EDUCATION_REGISTRATION_ELEMENTARY_PROCESS = "EDUCATION.REGISTRATION.ELEMENTARY.PROCESS";
    const EDUCATION_REGISTRATION_ELEMENTARY_PROCESS_START = "EDUCATION.REGISTRATION.ELEMENTARY.PROCESS.START";
    const EDUCATION_REGISTRATION_ELEMENTARY_PROCESS_SELECT_PERSONNEL_FOR_INITIAL_INTERVIEW = "EDUCATION.REGISTRATION.ELEMENTARY.PROCESS.SELECT_PERSONNEL_FOR_INITIAL_INTERVIEW";

    // const AMOUZESH_REGISTRATION_CONFIG = "amouzesh.registration.config";
    // const AMOUZESH_REGISTRATION_TAIDE_MODIR = "amouzesh.registration.taide_modir";
    // const AMOUZESH_REGISTRATION_TAIDE_MALI = "amouzesh.registration.taide_mali";

    const SYSTEM = "system";

    const CRM_TICKETING = "crm.ticketing";
    const CRM_TICKETING_CONFIG = "crm.ticketing.config";
    const CRM_STUDENT_LEAD = "crm.student_lead";
    const CRM_STUDENT_LEAD_NEW = "crm.student_lead.new";
    const CRM_STUDENT_LEAD_EDIT = "crm.student_lead.edit";
    const CRM_STUDENT_LEAD_DELETE = "crm.student_lead.delete";
    const CRM_STUDENT_LEAD_VIEW = "crm.student_lead.view";
    const CRM_STUDENT_LEAD_VIEW_CHANGE_STATE = "crm.student_lead.view.change_state";
    const CRM_STUDENT_LEAD_VIEW_CONVERT = "crm.student_lead.view.convert";
    const CRM_SMS_LIST = "crm.sms.list";
    const CRM_SMS_SEND = "crm.sms.send";

    const SYSTEM_SMS = "system.sms";

    const SYSTEM_USERS = "system.users";


    const QUIZ_BUILDER = "QUIZ_BUILDER";

    const QUIZ_BUILDER_QUIZ = "QUIZ_BUILDER.QUIZ";
    const QUIZ_BUILDER_QUIZ_VIEW = "QUIZ_BUILDER.QUIZ.VIEW";
    const QUIZ_BUILDER_QUIZ_NEW = "QUIZ_BUILDER.QUIZ.NEW";
    const QUIZ_BUILDER_QUIZ_EDIT = "QUIZ_BUILDER.QUIZ.EDIT";
    const QUIZ_BUILDER_QUIZ_DELETE = "QUIZ_BUILDER.QUIZ.DELETE";

    const QUIZ_BUILDER_QUESTION_BANK = "QUIZ_BUILDER.QUESTION_BANK";
    const QUIZ_BUILDER_QUESTION_BANK_VIEW = "QUIZ_BUILDER.QUESTION_BANK.VIEW";
    const QUIZ_BUILDER_QUESTION_BANK_NEW = "QUIZ_BUILDER.QUESTION_BANK.NEW";
    const QUIZ_BUILDER_QUESTION_BANK_EDIT = "QUIZ_BUILDER.QUESTION_BANK.EDIT";
    const QUIZ_BUILDER_QUESTION_BANK_DELETE = "QUIZ_BUILDER.QUESTION_BANK.DELETE";

    const QUIZ_BUILDER_QUESTION = "QUIZ_BUILDER.QUESTION";
    const QUIZ_BUILDER_QUESTION_VIEW = "QUIZ_BUILDER.QUESTION.VIEW";
    const QUIZ_BUILDER_QUESTION_NEW = "QUIZ_BUILDER.QUESTION.NEW";
    const QUIZ_BUILDER_QUESTION_EDIT = "QUIZ_BUILDER.QUESTION.EDIT";
    const QUIZ_BUILDER_QUESTION_DELETE = "QUIZ_BUILDER.QUESTION.DELETE";


    const EVENT = "event";
    const EVENT_MY = "event.my";
    const EVENT_VIEW = "event.view";
    const EVENT_NEW = "event.new";
    const EVENT_EDIT = "event.edit";
    const EVENT_DELETE = "event.delete";

    const USER = "user";
    const USER_CHANGE_PASSWORD = "user.change_password";

    const USER_CHANGE_USERNAME = "user.change_username";

    const BI = "bi";
    const BI_DASHBOARD = "bi.dashboard";
    const BI_DASHBOARD_VIEW = "bi.dashboard.view";
    const BI_DASHBOARD_EDIT = "bi.dashboard.edit";


    const PROCESS_MANAGEMENT = "PROCESS_MANAGEMENT";
    const PROCESS_MANAGEMENT_PROCESS = "PROCESS_MANAGEMENT.PROCESS";
    const PROCESS_MANAGEMENT_PROCESS_VIEW = "PROCESS_MANAGEMENT.PROCESS.VIEW";
    const PROCESS_MANAGEMENT_PROCESS_NEW = "PROCESS_MANAGEMENT.PROCESS.NEW";
    const PROCESS_MANAGEMENT_PROCESS_EDIT = "PROCESS_MANAGEMENT.PROCESS.EDIT";
    const PROCESS_MANAGEMENT_PROCESS_DELETE = "PROCESS_MANAGEMENT.PROCESS.DELETE";



}
