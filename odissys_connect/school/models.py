from django.db import models

# Choice Constants

SECTOR_CHOICES = [
    ('Middle', 'Middle'),
    ('Nursery', 'Nursery'),
    ('Primary', 'Primary'),
    ('Secondary', 'Secondary'),
    ('Special', 'Special'),
    ('Not Applicable', 'Not Applicable'),
]

TYPE_CHOICES = [
    ('Not Applicable', 'Not Applicable'),
    ('Infants & Juniors', 'Infants & Juniors'),
    ('Juniors', 'Juniors'),
    ('Middle', 'Middle'),
    ('Nursery', 'Nursery'),
    ('Nursery & Infants', 'Nursery & Infants'),
    ('Nursery, Infants & Juniors', 'Nursery, Infants & Juniors'),
    ('Primary', 'Primary'),
    ('Secondary', 'Secondary'),
    ('Special', 'Special'),
]

MEDIUM_CHOICES = [
    ('Not Applicable', 'Not Applicable'),
    ('Bilingual', 'Bilingual'),
    ('Dual Stream', 'Dual Stream'),
    ('English', 'English'),
    ('English with significant Welsh', 'English with significant Welsh'),
    ('Transitional', 'Transitional'),
    ('Welsh', 'Welsh'),
]

STATUS_CHOICES = [
    ('Active', 'Active'),
    ('Inactive', 'Inactive'),
    ('Dormant', 'Dormant'),
]


# School Onboarding Request Model

class SchoolOnboardingRequest(models.Model):
    REVIEW_STATUS_CHOICES = [
        ('PENDING', 'Pending'),
        ('APPROVED', 'Approved'),
        ('REJECTED', 'Rejected'),
    ]

    name = models.CharField(max_length=191)
    emails = models.TextField(blank=True, null=True)
    address = models.TextField()
    postcode = models.CharField(max_length=20)

    sector = models.CharField(max_length=50, choices=SECTOR_CHOICES, blank=True, null=True)
    type = models.CharField(max_length=100, choices=TYPE_CHOICES, blank=True, null=True)
    medium = models.CharField(max_length=100, choices=MEDIUM_CHOICES, blank=True, null=True)
    aln = models.BooleanField(default=False)

    local_authority = models.CharField(max_length=191, blank=True, null=True)
    website = models.URLField(max_length=100, blank=True, null=True)
    telephone = models.CharField(max_length=20, blank=True, null=True)
    religious_charter = models.CharField(max_length=191, blank=True, null=True)

    subscribed = models.BooleanField(default=False)
    logo = models.CharField(max_length=191, blank=True, null=True)
    school_number = models.CharField(max_length=30, blank=True, null=True)

    # Review workflow
    comments = models.TextField(blank=True, null=True)
    status = models.CharField(max_length=20, choices=REVIEW_STATUS_CHOICES, default='PENDING')
    
    # IDs
    submitted_by_id = models.IntegerField(blank=True, null=True)
    reviewed_by_id = models.IntegerField(blank=True, null=True)

    # Full names
    submitted_by = models.CharField(max_length=100, blank=True, null=True)
    reviewed_by = models.CharField(max_length=100, blank=True, null=True)
    
    reviewed_at = models.DateTimeField(blank=True, null=True)
    created_at = models.DateTimeField(auto_now_add=True)
    updated_at = models.DateTimeField(auto_now=True)

    def __str__(self):
        return f"{self.name} ({self.status})"
