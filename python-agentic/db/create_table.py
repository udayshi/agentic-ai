# create_tables.py
from db import engine, Base
from models import User

Base.metadata.create_all(bind=engine)  # creates users table in SQLite [web:61][web:56]
