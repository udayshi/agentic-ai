
from sqlalchemy import Column, Integer, String
from db.db import Base
from pydantic import BaseModel



class User(Base):
    __tablename__ = "users"

    id = Column(Integer, primary_key=True, index=True)
    name = Column(String, nullable=False)
    email = Column(String, unique=True, index=True)





class CustomUserArgs(BaseModel):
    name: str
    email: str


class EmptyArgs(BaseModel):
    """No-arg payload for tools that don't need input."""
    pass


class DeleteUserArgs(BaseModel):
    name: str
