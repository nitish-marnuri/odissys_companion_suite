from django.db import models


class ScwQuestionnaire(models.Model):
    laravel_id = models.BigIntegerField(unique=True)
    participant_id = models.IntegerField()
    completed = models.BooleanField(default=False)
    questionnaire_answers = models.JSONField()
    submitted_by_user_id = models.IntegerField(null=True, blank=True)
    questionnaire_type = models.CharField(max_length=50, default='scws')
    comments = models.TextField(blank=True, null=True)
    import_id = models.IntegerField(null=True, blank=True)
    created_at = models.DateTimeField()
    updated_at = models.DateTimeField()
    intervention_id = models.IntegerField(null=True, blank=True)

    class Meta:
        db_table = 'scw_questionnaire'
        ordering = ['participant_id', '-created_at']

    def __str__(self):
        return f"SCW Questionnaire - Participant: {self.participant_id}"


class SdqQuestionnaire(models.Model):
    laravel_id = models.BigIntegerField(unique=True)
    participant_id = models.IntegerField()
    questionnaire_answers = models.JSONField()
    submitted_by_user_id = models.IntegerField(null=True, blank=True)
    questionnaire_type = models.CharField(max_length=50, default='sdq')
    comments = models.TextField(blank=True, null=True)
    import_id = models.IntegerField(null=True, blank=True)
    created_at = models.DateTimeField()
    updated_at = models.DateTimeField()
    intervention_id = models.IntegerField(null=True, blank=True)

    class Meta:
        db_table = 'sdq_questionnaire'
        ordering = ['participant_id', '-created_at']

    def __str__(self):
        return f"SDQ Questionnaire - Participant: {self.participant_id}"


class ResilienceQuestionnaire(models.Model):
    laravel_id = models.BigIntegerField(unique=True)
    created_at = models.DateTimeField()
    updated_at = models.DateTimeField()
    participant_id = models.IntegerField()
    submitted_by_user_id = models.IntegerField(null=True, blank=True)
    questionnaire_type = models.CharField(max_length=50, default='nmrq')
    score = models.IntegerField(null=True, blank=True)
    questionnaire_answers = models.JSONField()
    intervention_id = models.IntegerField(null=True, blank=True)

    class Meta:
        db_table = 'resilience_questionnaire'
        ordering = ['participant_id', '-created_at']

    def __str__(self):
        return f"Resilience Questionnaire - Participant: {self.participant_id}"

class ParticipantFeedback(models.Model):
    laravel_id = models.BigIntegerField(unique=True)
    created_at = models.DateTimeField()
    updated_at = models.DateTimeField()
    school_id = models.IntegerField(null=True, blank=True)
    participant_id = models.IntegerField()
    intervention_id = models.IntegerField(null=True, blank=True)
    submitted_by_user_id = models.IntegerField(null=True, blank=True)
    questionnaire_type = models.CharField(max_length=50, default='feedback')
    age_group = models.CharField(max_length=50, null=True, blank=True)
    questionnaire_answers = models.JSONField()

    class Meta:
        db_table = 'participant_feedback'
        ordering = ['participant_id', '-created_at']

    def __str__(self):
        return f"Participant Feedback - Participant: {self.participant_id}"
    
