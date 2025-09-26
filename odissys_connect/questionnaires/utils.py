import requests
from django.conf import settings

from core.laravel_api import laravel_login, laravel_get_data
from questionnaires.models import ScwQuestionnaire, SdqQuestionnaire, ResilienceQuestionnaire, ParticipantFeedback

QUESTIONNAIRE_CONFIGS = {
    'scws': {
        'endpoint': 'scws-questionnaires',
        'model': ScwQuestionnaire,
        'fields': {
            'laravel_id': 'laravel_id',
            'participant_id': 'participant_id',
            'completed': 'completed',
            'questionnaire_answers': 'questionnaire_answers',
            'submitted_by_user_id': 'submitted_by_user_id',
            'questionnaire_type': 'questionnaire_type',
            'comments': 'comments',
            'import_id': 'import_id',
            'created_at': 'created_at',
            'updated_at': 'updated_at',
            'intervention_id': 'intervention_id',
        }
    },
    'sdq': {
        'endpoint': 'sdq-questionnaires',
        'model': SdqQuestionnaire,
        'fields': {
            'laravel_id': 'laravel_id',
            'participant_id': 'participant_id',
            'questionnaire_answers': 'questionnaire_answers',
            'submitted_by_user_id': 'submitted_by_user_id',
            'questionnaire_type': 'questionnaire_type',
            'comments': 'comments',
            'import_id': 'import_id',
            'created_at': 'created_at',
            'updated_at': 'updated_at',
            'intervention_id': 'intervention_id',
        }
    },
    'resilience': {
        'endpoint': 'resilience-questionnaires',
        'model': ResilienceQuestionnaire,
        'fields': {
            'laravel_id': 'laravel_id',
            'created_at': 'created_at',
            'updated_at': 'updated_at',
            'participant_id': 'participant_id',
            'submitted_by_user_id': 'submitted_by_user_id',
            'questionnaire_type': 'questionnaire_type',
            'score': 'score',
            'questionnaire_answers': 'questionnaire_answers',
            'intervention_id': 'intervention_id',
        }
    },
    'feedback': {
        'endpoint': 'participant-feedback-questionnaires',
        'model': ParticipantFeedback,
        'fields': {
            'laravel_id': 'laravel_id',
            'created_at': 'created_at',
            'updated_at': 'updated_at',
            'school_id': 'school_id',
            'participant_id': 'participant_id',
            'intervention_id': 'intervention_id',
            'submitted_by_user_id': 'submitted_by_user_id',
            'questionnaire_type': 'questionnaire_type',
            'age_group': 'age_group',
            'questionnaire_answers': 'questionnaire_answers',
        }
    }
}


def sync_questionnaires_from_laravel(questionnaire_type):
    """

    Generalised syncer script, tightly coupled to QUESTIONNAIRE_CONFIGS.

    Syncs data from Laravels API endpoints, transposes the JSON responses and stores them in the Django DB.

    Uses as a caching solution to avoid hammering the Laravel endpoints for analysis work.

    Ideally, this should be moved to a management command/background process.

    For now, this can be called anytime you require the Django database to be updated with new questionnaire data.

    Use this SPARINGLY, try not to call this function often, it's a work horse.

    Call it like so:
    - sync_questionnaires_from_laravel("scws")
    - sync_questionnaires_from_laravel("sdq")
    - sync_questionnaires_from_laravel("resilience")
    - sync_questionnaires_from_laravel("feedback")

    """

    # make sure the questionnaire is in config mapping
    if questionnaire_type not in QUESTIONNAIRE_CONFIGS:
        return {"error": f"questionnaire type not found in config mapping!: {questionnaire_type}"}, 400

    config = QUESTIONNAIRE_CONFIGS[questionnaire_type]

    try:
        # admin details are set in .env file
        login_data = laravel_login(
            settings.LARAVEL_ADMIN_EMAIL,
            settings.LARAVEL_ADMIN_PASSWORD
        )
        token = login_data.get('token')
        data = laravel_get_data(config['endpoint'], token)

        for item in data:
            # extract only the answer fields into a separate JSON object
            questionnaire_answers = {}
            for key, value in item.items():
                if key.startswith('answer_') and value is not None:
                    questionnaire_answers[key] = value

            fields = {}
            for django_field, laravel_field in config['fields'].items():
                if django_field == 'laravel_id':
                    continue

                if django_field == 'questionnaire_answers':
                    fields[django_field] = questionnaire_answers
                    continue

                if django_field == 'questionnaire_type':
                    fields[django_field] = questionnaire_type
                    continue

                if django_field == 'completed':
                    if laravel_field in item:
                        fields[django_field] = bool(item.get(laravel_field, 0))
                    continue

                val = item.get(laravel_field)

                if val is None and django_field == 'comments':
                    val = ''

                fields[django_field] = val

            model = config['model']
            model.objects.get_or_create(
                laravel_id=item['id'],
                defaults=fields
            )

        return {"success": f"Synced {len(data)} {questionnaire_type} questionnaires"}, 200

    except requests.exceptions.RequestException as e:
        return {"error": f"Network error: {str(e)}"}, 502

