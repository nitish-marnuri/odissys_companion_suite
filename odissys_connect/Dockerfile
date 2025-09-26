FROM python:3.12-slim
RUN apt-get update && apt-get install -y \
  pkg-config \
  libmariadb3 \
  libmariadb-dev \
  build-essential \
  vim \
  netcat-traditional \
  && rm -rf /var/lib/apt/lists/*

RUN mkdir /app

WORKDIR /app

ENV PYTHONDONTWRITEBYTECODE=1
ENV PYTHONUNBUFFERED=1

RUN pip install --upgrade pip

COPY ./requirements.txt /app/

RUN pip install --no-cache-dir -r requirements.txt

COPY . .

EXPOSE 8000

# entry point script

COPY django_entrypoint.sh /django_entrypoint.sh
RUN chmod +x /django_entrypoint.sh
CMD ["/django_entrypoint.sh"]
