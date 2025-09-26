from datetime import datetime, timedelta
from django.utils import timezone
import pytz
from collections import defaultdict
import numpy as np

from rest_framework.decorators import  authentication_classes
from rest_framework.views import APIView
from rest_framework.response import Response
from rest_framework import permissions, status
from core.auth import LaravelSanctumAuthentication
from core.laravel_api import laravel_get_data

class ScwsAnalyticsStatsView(APIView):
    """
    Returns aggregated stats for SCW questionnaires by fetching all data
    from the Laravel API and processing it.
    """
    authentication_classes = [LaravelSanctumAuthentication]
    permission_classes = [permissions.IsAuthenticated]

    def get(self, request):
        try:
            data = laravel_get_data("scws-questionnaires", request.auth)
            
            if not data or isinstance(data, dict) and data.get("error"):
                return Response(data, status=status.HTTP_500_INTERNAL_SERVER_ERROR)
            
            # Use timezone.now() to get an offset-aware datetime object
            end_date = timezone.now()
            
            date_range = request.query_params.get("dateRange")
            
            if date_range == "last30days":
                start_date = end_date - timedelta(days=30)
            else:
                # --- CORRECTED LINE IS HERE ---
                # Use pytz.utc to create a timezone-aware datetime
                start_date = datetime.min.replace(tzinfo=pytz.utc)
            
            filtered_data = []
            for q in data:
                created_at_str = q.get("created_at")
                if created_at_str:
                    created_at_date = datetime.fromisoformat(created_at_str.replace("Z", "+00:00"))
                    
                    if start_date <= created_at_date <= end_date:
                        filtered_data.append(q)
            
            if not filtered_data:
                return Response({"message": "No data found for the selected period."}, status=200)

            # Step 3: Aggregate the filtered data for visualization.
            all_answers = defaultdict(list)
            score_counts = defaultdict(lambda: defaultdict(int))
            
            for q in filtered_data:
                for i in range(1, 16):
                    answer_key = f"answer_{i}"
                    if answer_key in q and q[answer_key] is not None:
                        try:
                            score = int(q[answer_key])
                            all_answers[f"Q{i}"].append(score)
                            score_counts[f"Q{i}"][score] += 1
                        except (ValueError, TypeError):
                            continue

            # Calculate average scores
            average_scores = []
            for i in range(1, 16):
                question_label = f"Q{i}"
                answers = all_answers.get(question_label, [])
                if answers:
                    avg_score = np.mean(answers)
                    average_scores.append({
                        "question": question_label,
                        "average_score": round(avg_score, 2),
                    })
            
            # Prepare score distribution data
            score_distribution = {
                q: [{"score": s, "count": c} for s, c in counts.items()]
                for q, counts in score_counts.items()
            }

            return Response({
                "average_scores": average_scores,
                "score_distribution": score_distribution,
            })

        except Exception as e:
            return Response(
                {"error": f"An error occurred: {e}"}, status=status.HTTP_500_INTERNAL_SERVER_ERROR
            )